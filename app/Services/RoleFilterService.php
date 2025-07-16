<?php

namespace App\Services;

class RoleFilterService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function decryptToken($token)
    {
        try {
            $decrypted = decrypt(urldecode($token));
            [$key, $value] = explode('|', $decrypted);

            if ($key !== 'role_id') {
                return null;
            }

            return [$key => $value];
        } catch (\Exception $e) {
            return null;
        }
    }
}
