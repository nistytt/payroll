<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['name', 'permissions'];

    function getPermissionsAttribute($param)
    {
        $data = [];
        try {
            $data = json_decode($param, true);
        } catch (\Throwable $th) {
            // $param = json_decode($param, true);
        }
        return $data;
    }
}
