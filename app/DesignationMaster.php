<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DesignationMaster extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_desig_master';
    protected $primaryKey = 'desig_id';
}
