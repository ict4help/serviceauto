<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use App\Helpers\AppVersionHelper;
use App\Helpers\LicenseHelper;
use ZipArchive;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Company;
use App\Models\Item;
use App\Models\Timezone;
use DB;
use Auth;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin.office'); // Block all controller
        //$this->middleware('check.admin.office')->only(['create', 'store', 'edit', 'update', 'destroy']); // Block only the specified methods
        // ... for know we control the access in routes with middleware but can be used on each controller too
    }

    public function licenseCheck()
    {

        $result = LicenseHelper::checkLicense();

        $today = \Carbon\Carbon::today();
        $endDate = isset($result['end_date']) ? \Carbon\Carbon::parse($result['end_date']) : null;

        if ($endDate) {
            $isExpired = $endDate->lt($today); // expired if endDate is before today
            $diffInDays = $today->diffInDays($endDate);
            $isExpiringSoon = !$isExpired && $endDate->gt($today) && $diffInDays <= 7;
        } else {
            // Handle missing end_date case here
            $isExpired = false;
            $isExpiringSoon = false;
        }

        /*if (!$result['valid']) {
            return response()->json([
                'status' => 'invalid',
                'message' => __('messages.license_invalid', [
                    'status' => $result['status'] ?? 'Unknown',
                    'message' => $result['message'] ?? 'License is not valid or expired.'
                ]),
            ], 403);
        }*/

        /*if (!$result['valid']) {
            return response()->json([
                'status' => 'Inactive',
                'message' => __('messages.license_inactive', [
                    'status' => $result['status'] ?? 'Unknown',
                    // 'message' => $result['message'] ?? 'License is not valid or expired.'
                    'message' => $result['message'] ?? __('messages.license_invalid_default'),
                    'expired' => null,
                    'expiring_soon' => null,
                ]),
            ], 200);
        }*/

        if (!$result['valid']) {
            return response()->json([
                'status' => 'Inactive',
                'message' => __('messages.license_invalid', [
                    'status' => $result['status'] ?? 'Unknown',
                    // 'message' => $result['message'] ?? 'License is not valid or expired.'
                    'message' => $result['message'] ?? __('messages.license_invalid_default'),
                    'expired' => null,
                    'expiring_soon' => null,
                ]),
            ], 404);
        }

        return response()->json([
            'status' => 'Active',
            'license_key' => $result['license_key'] ?? null,
            'message' => __('messages.license_active', ['license' => $result['license_key']]),
            'end_date' => $result['end_date'] ?? null,
            'expired' => $isExpired,
            'expiring_soon' => $isExpiringSoon,
        ]);
    }

    public function importUpdate(Request $request)
    {
        $license = LicenseHelper::checkLicense();
        if (!$license['valid']) {
            return back()->withErrors(['license' => '❌ License is not valid or inactive.']);
        }

        Request::validate([
            'update_file' => 'required|file|mimes:zip|max:51200',
        ]);

        $zipFile = Request::file('update_file');
        $zipPath = storage_path('app/updates/update.zip');
        $extractPath = storage_path('app/updates/temp');
        $backupPath = storage_path('app/updates/backup_' . date('Ymd_His') . '.zip');

        try {
            // Backup current app and get current version for rollback
            $this->backupApp($backupPath);
            $this->logUpdate("Backup created at $backupPath");

            $currentVersion = AppVersionHelper::getAppVersion();

            // Store update zip
            $zipFile->move(storage_path('app/updates'), 'update.zip');

            $zip = new ZipArchive;
            if ($zip->open($zipPath) === TRUE) {

                // Read version from version.txt
                $versionInZip = $zip->getFromName('version.txt');
                if (!$versionInZip) {
                    throw new \Exception('version.txt missing from update package.');
                }
                $versionInZip = trim($versionInZip);

                // Validate version format
                if (!$this->validateVersionFormat($versionInZip)) {
                    throw new \Exception("Invalid version format ($versionInZip). Expected format: x.y.z");
                }

                if (version_compare($versionInZip, $currentVersion, '<=')) {
                    throw new \Exception("Update version ($versionInZip) is not newer than current version ($currentVersion).");
                }

                // Check required folders in zip
                $requiredFolders = ['app/', 'routes/', 'resources/'];
                $containsRequired = false;

                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $name = $zip->getNameIndex($i);
                    foreach ($requiredFolders as $folder) {
                        if (str_starts_with($name, $folder)) {
                            $containsRequired = true;
                            break 2;
                        }
                    }
                }

                if (!$containsRequired) {
                    $zip->close();
                    throw new \Exception('Invalid update ZIP structure. Missing key folders.');
                }

                $zip->extractTo($extractPath);
                $zip->close();
            } else {
                throw new \Exception('Failed to open the update ZIP file.');
            }

            \Illuminate\Support\Facades\File::copyDirectory($extractPath, base_path());

            // Composer dump-autoload
            exec('composer dump-autoload');

            // Cleanup extracted files & update zip
            \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
            \Illuminate\Support\Facades\File::delete($zipPath);

            // Save new version in DB
            $maxId = DB::table('settings')->max('id');
            DB::table('settings')->where('id', $maxId)->update(
                ['appversion' => $versionInZip]
            );

            $this->logUpdate("Update to version $versionInZip applied successfully.");

            return back()->with('success', '✅ Update applied successfully.');

        } catch (\Exception $e) {
            $this->logUpdate("Update failed: " . $e->getMessage());

            // Attempt rollback if backup exists
            if (file_exists($backupPath)) {
                try {
                    $this->rollbackApp($backupPath, $currentVersion);
                    $this->logUpdate("Rollback successful after failure.");
                } catch (\Exception $rollbackEx) {
                    $this->logUpdate("Rollback failed: " . $rollbackEx->getMessage());
                    return back()->withErrors([
                        'update_file' => '❌ Update failed AND rollback failed. Manual intervention required.',
                    ]);
                }
            }

            return back()->withErrors(['update_file' => '❌ Update failed: ' . $e->getMessage()]);
        }
    }

    protected function backupApp(string $backupPath)
    {
        $zip = new ZipArchive();
        if ($zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Cannot create backup ZIP.');
        }

        $foldersToBackup = [
            // base_path(), // Backup the root folder
            base_path('app\Models'), // Backup the Models folder
            // base_path('app'), // Backup the app folder
            // base_path('routes'), // Backup the routes folder
            // base_path('resources'), // Backup the resources folder
            // base_path('public'), // optional
            // base_path('database'), // optional
            // add other folders if needed
        ];

        foreach ($foldersToBackup as $folder) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($folder),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen(base_path()) + 1);

                    $zip->addFile($filePath, $relativePath);
                }
            }
        }

        $zip->close();
    }

    protected function rollbackApp(string $backupPath, string $versionToRestore)
    {
        $zip = new ZipArchive();
        if ($zip->open($backupPath) === TRUE) {
            $zip->extractTo(base_path());
            $zip->close();

            // Restore previous version in DB
            $maxId = DB::table('settings')->max('id');
            DB::table('settings')->where('id', $maxId)->update(
                ['appversion' => $versionToRestore]
            );

        } else {
            throw new \Exception('Cannot open backup ZIP for rollback.');
        }
    }

    protected function validateVersionFormat(string $version): bool
    {
        return preg_match('/^\d+\.\d+\.\d+$/', $version) === 1;
    }

    protected function logUpdate(string $message)
    {
        $logFile = storage_path('logs/update.log');
        $date = now()->toDateTimeString();
        file_put_contents($logFile, "[$date] $message" . PHP_EOL, FILE_APPEND);
    }

    public function showUpdateLogs()
    {
        $logFile = storage_path('logs/update.log');

        if (!file_exists($logFile)) {
            $logs = ['No update logs found.'];
        } else {
            // Read last 100 lines for performance
            $logs = array_reverse(array_filter(array_slice(file($logFile), -100)));
        }

        return view('settings.update-logs', compact('logs'));
    }

    public function runCleanup(Request $request)
    {
        Artisan::call('run:updatecleanup');
        Artisan::call('cache:clear');
        Artisan::call('cache:forget available_locales');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        system('composer dump-autoload');
        exec('composer dump-autoload');
        passthru('composer dump-autoload');
        shell_exec('php artisan dump-autoload');
        shell_exec('composer dump-autoload');
        Artisan::call('route:clear');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function downloadZip()
    {
        $version = \App\Helpers\AppVersionHelper::getRemoteVersion();
        // dd($version);

        if (!$version) {
            abort(500, 'Could not determine remote version.');
        }

        $licenseServerPath = Setting::orderBy('id', 'desc')->value('licenseserverpath');
        $licenseServerPath = rtrim($licenseServerPath, '/');

        // This should point to the ZIP file, e.g., /updates/update_v1.2.3.zip
        $zipUrl = $licenseServerPath . "/releases/update_{$version['latest_version']}.zip";

        try {
            $response = Http::timeout(15)->get($zipUrl);

            if (!$response->successful()) {
                abort(404, 'Update ZIP not found.');
            }

            $filename = "update_{$version['latest_version']}.zip";

            return response($response->body(), 200)
                ->header('Content-Type', 'application/zip')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            abort(404, 'Failed to fetch update file.');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = DB::table('settings')->max('id');
        
        return redirect()->route('setting.edit', [$ids]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $setting = Setting::findOrFail($id);

        $users = User::all();
        $userscount = User::count();
        $vehicles = Vehicle::all();
        $vehiclescount = Vehicle::count();
        $companies = Company::all();
        $companiescount = Company::count();
        $itemscount = Item::count();
        $vendors = User::where('status', 'Active')->role('Vendor')->orderBy('name', 'desc')->get();
        $vendorscount = User::where('status', 'Active')->role('Vendor')->orderBy('name', 'desc')->COUNT();
        $timezones = Timezone::all();
        $appversion = Setting::value('appversion');

        $logFile = storage_path('logs/update.log');

        if (!file_exists($logFile)) {
            $logs = ['N/A'];
        } else {
            // Read last 100 lines for performance
            $logs = array_reverse(array_filter(array_slice(file($logFile), -100)));
        }

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('setting.edit', compact('setting', 'users', 'userscount', 'vehicles', 'vehiclescount', 'companies', 'companiescount', 'itemscount', 'vendors', 'vendorscount', 'timezones', 'logs', 'appversion', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Setting $setting)
    {
        //
        $data = $request::only(['timezone', 'sitename', 'sitepath', 'show_site_logo', 'show_invoice_note', 'show_company_term', 'show_company_note', 'show_link', 'license', 'licenseserverpath', 'calendartimegrid', 'cronjobartisancommand', 'classcontainer', 'registerstatus']);

        foreach ($data as $key => $value) {
            if ($setting->$key != $value) {
                $setting->$key = $value;
            }
        }

        $setting->save();

        return redirect()->back()->with('success', __('general.Record_Updated'));
    }
}
