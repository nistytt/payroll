<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class PermissionHelper
{
    /**
     * url block
     */
    public static function check($permission, $type = true)
    {
        if (Auth::check() && !empty(Auth::user()->role->permissions)) {
            foreach ($permission as $key => $value) {
                if (in_array($value, Auth::user()->role->permissions)) {
                    if ($type == true) {
                        return;
                    } else {
                        return true;
                    }
                    break;
                }
            }
        }
        if ($type == true) {
            abort(401);
        }
        return false;
    }
}
