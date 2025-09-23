<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class payrollProcessHistory extends Model
{
    protected $table = 'tbl_payroll_process_history';
    public $timestamps = false;

    /**
     * Get the user that owns this history.
     */
    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
