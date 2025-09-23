<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankMaster extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_bank_master';
    protected $primaryKey = 'bank_id';

}
