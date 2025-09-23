<?php

namespace App\Helpers;

use App\AccChangeLogs;
use App\EmployeeMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Helper
{
    /**
     * trim the number
     * in null returns 0 
     */
    public static function ifscTrim($str)
    {
        return $str != null ?  (int) filter_var($str, FILTER_SANITIZE_NUMBER_INT) : 0;
    }

    /**
     * remove cotetion
     */
    public static function rmCot($str)
    {
        return str_replace("'", "", $str);
    }

    /**
     * remove all
     */
    public static function rmAll($str)
    {
        return strtolower(trim(str_replace(["'", ","], "", $str)));
    }

    /**
     * Converts an integer into the alphabet base (A-Z).
     *
     * @param int $n This is the number to convert.
     * @return string The converted number.
     * @author Theriault
     *
     */
    public static function num2alpha($n)
    {
        $r = '';
        for ($i = 1; $n >= 0 && $i < 10; $i++) {
            $r = chr(0x41 + ($n % pow(26, $i) / pow(26, $i - 1))) . $r;
            $n -= pow(26, $i);
        }
        return $r;
    }

    /**
     * Converts an alphabetic string into an integer.
     *
     * @param int $n This is the number to convert.
     * @return string The converted number.
     * @author Theriault
     *
     */
    public static function alpha2num($a)
    {
        $r = 0;
        $l = strlen($a);
        for ($i = 0; $i < $l; $i++) {
            $r += pow(26, $i) * (ord($a[$l - $i - 1]) - 0x40);
        }
        return $r - 1;
    }

    /**
     * acc change tracker
     */
    public static function emp_account_change(Request $request, $id)
    {
        $old_data = EmployeeMaster::with('office', 'designation', 'salary_group')->where('emp_id', $id)->first();
        
        if (
            $request->emp_bank_acc_number != $old_data->emp_bank_acc_number ||
            $request->emp_bank_ifsc_code != $old_data->emp_bank_ifsc_code
        ) {
            $user = Auth::user();
            AccChangeLogs::create([
                'done_by' => json_encode([$user->id, $user->name, $user->email], true),
                'old_data' => json_encode($old_data->toArray(), true),
                'new_data' => json_encode($request->all(), true),
            ]);
        }
    }
}
