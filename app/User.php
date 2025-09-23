<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'role_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = ['role'];

    function getRoleAttribute()
    {
        return $this->attributes['role'] = $this->role_details()->first();
    }

    function role_details()
    {
        return $this->hasOne(Role::class, 'id', 'role_id');
    }
    /**
     * Get the user's permission.
     *
     * @param  string  $value
     * @return string
     */
    // public function getUserPermission()
    // {
    //     return explode($value);
    // }
}
