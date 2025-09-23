<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccChangeLogs extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_acc_change_logs';
    protected $fillable = [
        'done_by', 'old_data', 'new_data'
    ];
    function getDoneByAttribute($param)
    {
        return json_decode($param, true) ?? [];
    }
    function getOldDataAttribute($param)
    {
        return json_decode($param, true) ?? [];
    }
    function getNewDataAttribute($param)
    {
        return json_decode($param, true) ?? [];
    }
}
