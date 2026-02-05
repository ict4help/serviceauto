<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Item;
use App\Models\Vehicle;
use App\Models\Appointment;

Route::get('/', function () {
    return view('home');
});

Auth::routes();
// Auth::routes(['login' => true]); // ✅ disables default /login route

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::post('/locale', App\Http\Controllers\LanguagesController::class)->name('language.switch');
Route::post('/language-switch', [App\Http\Controllers\LanguagesController::class, 'languageSwitch'])->name('language.switch');
Route::get('/applogo/{file}', 'App\Http\Controllers\FilesController@getLogo')->name('appLogo');
Route::get('/appicon/{file}', 'App\Http\Controllers\FilesController@getIcon')->name('appIcon');

Route::prefix('install')->group(function() {
    Route::get('/', [App\Http\Controllers\InstallationsController::class, 'welcome'])->name('install.welcome');
    Route::get('/step', [App\Http\Controllers\InstallationsController::class, 'step'])->name('install.step');
    Route::get('/step1', [App\Http\Controllers\InstallationsController::class, 'step1'])->name('install.step1');
    Route::post('/saveStep1', [App\Http\Controllers\InstallationsController::class, 'saveStep1'])->name('install.saveStep1');
    Route::get('/step2', [App\Http\Controllers\InstallationsController::class, 'step2'])->name('install.step2');
    Route::post('/runMigration', [App\Http\Controllers\InstallationsController::class, 'runMigration'])->name('install.runMigration');
    Route::get('/done', [App\Http\Controllers\InstallationsController::class, 'step3'])->name('install.step3');
});

// Admin-only routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', App\Http\Controllers\UsersController::class);
    // Route::resource('parts', App\Http\Controllers\PartsController::class);
});

// Auth::routes(['register' => false]); // ✅ disables default /register route
Route::middleware(['guest', 'check.registration'])->group(function () {
    Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});

// Common Routes
Route::middleware(['auth'])->group(function () {
    
    // ... for now we control the access in routes on each controller too under construct function (See UsersController) but can be used with middleware here in Routes (See User route) 

    Route::get('/description', function () { return view('description');});
    Route::get('/documentation', function () { return view('documentation');});

    // Profiles
    // Route::resource('profile', App\Http\Controllers\ProfilesController::class);
    Route::get('/profile', [App\Http\Controllers\ProfilesController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfilesController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [App\Http\Controllers\ProfilesController::class, 'destroy'])->name('profile.destroy');

    //Setting
    Route::resource('setting', App\Http\Controllers\SettingsController::class)->middleware('check.admin.office');
    // Route::post('/setting/save', [App\Http\Controllers\SettingsController::class, 'save'])->name('setting.save');
    Route::get('/license-check', [App\Http\Controllers\SettingsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [App\Http\Controllers\SettingsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [App\Http\Controllers\SettingsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-update-cleanup', [\App\Http\Controllers\SettingsController::class, 'runCleanup'])->name('update.cleanup');
    Route::get('/update/download', [\App\Http\Controllers\SettingsController::class, 'downloadZip'])->name('update.download');

    //User
    Route::resource('user', App\Http\Controllers\UsersController::class);
    Route::get('/user/filter/{token}', [App\Http\Controllers\UsersController::class, 'index'])->name('users.filter');
    // Route::resource('user', App\Http\Controllers\UsersController::class)->middleware('check.admin.office');
    //Route::resource('user', UsersController::class)->only(['index', 'show']); // Public methods without middleware
    //Route::resource('user', UsersController::class)->except(['index', 'show'])->middleware('check.admin.office'); // Protected methods
    
    // Appointments
    // Route::resource('appointment', App\Http\Controllers\AppointmentsController::class);
    Route::get('/appointment/show/{id}', [App\Http\Controllers\AppointmentsController::class, 'show'])->name('appointment.show');
    Route::get('/appointment/calendar', [App\Http\Controllers\AppointmentsController::class, 'index'])->name('appointment.calendar');
    Route::get('/appointment/create/{date}', [App\Http\Controllers\AppointmentsController::class, 'create'])->name('appointment.create')->middleware('check.admin.office');
    Route::get('/appointment/new', [App\Http\Controllers\AppointmentsController::class, 'new'])->name('appointment.new')->middleware('check.admin.office');
    Route::post('/appointment/store', [App\Http\Controllers\AppointmentsController::class, 'store'])->name('appointment.store');
    Route::get('/appointment/edit/{id}', [App\Http\Controllers\AppointmentsController::class, 'edit'])->name('appointment.edit');
    Route::put('/appointment/update/{id}', [App\Http\Controllers\AppointmentsController::class, 'update'])->name('appointment.update');
    Route::get('/appointments-json', [App\Http\Controllers\AppointmentsController::class, 'json']);
    Route::get('/appointment-vehicle-dropdown', [App\Http\Controllers\AppointmentsController::class, 'getVehiclesByClient']);
    Route::post('/appointment/update-date', [App\Http\Controllers\AppointmentsController::class, 'updateDate']);
    Route::post('/appointment/update-time', [App\Http\Controllers\AppointmentsController::class, 'updateTime']);
    Route::post('/appointment/resize', [App\Http\Controllers\AppointmentsController::class, 'resize'])->name('appointment.resize');
    Route::delete('/appointment/destroy/{id}', [App\Http\Controllers\AppointmentsController::class, 'destroy'])->name('appointment.destroy');

    // Companies
    Route::resource('company', App\Http\Controllers\CompaniesController::class)->middleware('check.admin.office');

    // Currencies
    Route::resource('currency', App\Http\Controllers\CurrenciesController::class)->middleware('check.admin.office');

    //Tax
    Route::resource('tax', 'App\Http\Controllers\TaxesController')->middleware('check.admin.office');
    Route::post('tax_mass_destroy', [App\Http\Controllers\TaxesController::class, 'massDestroy'])->name('tax.mass_destroy');

    // Items
    Route::resource('item', App\Http\Controllers\ItemsController::class)->middleware('check.admin.office');
    Route::get('/itemSelection', [App\Http\Controllers\ItemsController::class, 'indexSelection'])->name('item.indexSelection')->middleware('check.admin.office');
    Route::get('/item/{id}/copy', [App\Http\Controllers\ItemsController::class, 'copyItem'])->name('item.copy');
    Route::post('newitemvendor', [App\Http\Controllers\ItemsController::class, 'itemVendorStore'])->name('itemVendor.store');
    Route::post('newunitmeasure', [App\Http\Controllers\ItemsController::class, 'itemUnitMeasureStore'])->name('itemUnitMeasure.store');
    Route::post('newitemlocation', [App\Http\Controllers\ItemsController::class, 'itemLocationStore'])->name('itemLocation.store');

    //ItemLocation
    Route::resource('itemlocation', 'App\Http\Controllers\ItemLocationsController')->middleware('check.admin.office');
    Route::get('/itemlocation/{id}/copy', [App\Http\Controllers\ItemLocationsController::class, 'copyLocation'])->name('itemlocation.copy');

    //UnitMeasure
    Route::resource('unitmeasure', 'App\Http\Controllers\UnitMeasuresController')->middleware('check.admin.office');
    Route::get('/unitmeasure/{id}/copy', [App\Http\Controllers\UnitMeasuresController::class, 'copyUnitMeasure'])->name('unitmeasure.copy');

    //Invoices
    Route::resource('invoice', 'App\Http\Controllers\InvoicesController')->middleware('check.admin.office');
    Route::get('/invoiceSelection', [App\Http\Controllers\InvoicesController::class, 'indexSelection'])->name('invoice.indexSelection');
    Route::post('invoice_mass_destroy', [App\Http\Controllers\InvoicesController::class, 'massDestroy'])->name('invoice.mass_destroy');
    Route::get('itemid-dropdown', function(Request $request){

        $itemid = $request->input('item_id');

        // Fetch the item
        $item = Item::where('id', $itemid)->where('status', 'Active')->first(); // Fetch a single item

        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'code' => $item->code,
            'tax_id' => $item->tax_id,
            'price' => $item->price,
        ]);
    });
    Route::get('/invoice/{id}/pdf', [App\Http\Controllers\InvoicesController::class, 'generatePDF'])->name('invoice.generatePDF');
    Route::get('/invoice/{id}/clone', [App\Http\Controllers\InvoicesController::class, 'cloneInvoice'])->name('invoice.cloneInvoice');
    Route::get('/get-services-by-client/{client}', [App\Http\Controllers\InvoicesController::class, 'getServicesByClient']);
    Route::get('/invoice-income', [App\Http\Controllers\InvoicesController::class, 'invoiceIncome'])->name('invoice.income');
    Route::get('/invoice-expense', [App\Http\Controllers\InvoicesController::class, 'invoiceExpense'])->name('invoice.expense');

    //InvoiceItem
    Route::resource('invoiceitem', 'App\Http\Controllers\InvoiceItemsController');
    Route::post('/destroyItem{id}', [App\Http\Controllers\InvoiceItemsController::class, 'destroyItem'])->name('invoiceitem.destroyItem');
    
    // Vehicles
    Route::resource('vehicle', App\Http\Controllers\VehiclesController::class);
    
    // Services
    Route::resource('service', App\Http\Controllers\ServicesController::class);
    Route::get('/labour-hours', [App\Http\Controllers\ServicesController::class, 'labourHoursMechanic'])->name('service.labourhours');

    //UserAction
    Route::resource('useraction', 'App\Http\Controllers\UserActionsController');
    Route::post('useraction_mass_destroy', ['uses' => 'App\Http\Controllers\UserActionsController@massDestroy', 'as' => 'useraction.mass_destroy']);
    Route::get('useraction_deleteall', [App\Http\Controllers\UserActionsController::class, 'DeleteAll'])->name('useraction.DeleteAll');

    //Setting-Commands
    Route::post('cacheclear', function () {
        if (Auth::user()->role_id == 'Admin') {
            Artisan::call('cache:clear');
            Artisan::call('cache:forget available_locales');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
    })->name('cacheclear');
    Route::post('configclear', function () {
        if (Auth::user()->role_id == 'Admin') {
            Artisan::call('config:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('configclear');
    Route::post('viewclear', function () {
        if (Auth::user()->role_id == 'Admin') {
            Artisan::call('view:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('viewclear');
    Route::post('composer-dump-autoload', function () {
        if (Auth::user()->role_id == 'Admin') {
            // shell_exec('php artisan dump-autoload');
            shell_exec('composer dump-autoload');
            Artisan::call('optimize:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('composer-dump-autoload');
    Route::post('routeclear', function () {
        if (Auth::user()->role_id == 'Admin') {
            Artisan::call('route:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('routeclear');
    Route::post('keygenerate', function () {
        if (Auth::user()->role_id == 'Admin') {
            Artisan::call('key:generate');
            Auth::guard('web')->logout();
            return redirect('/');
        }else{
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('keygenerate');
    
    
});
