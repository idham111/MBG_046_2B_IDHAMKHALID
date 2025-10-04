<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * 
     * @var bool
     */
    public $timestamps = false;

    /**
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * 
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * 
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
       
            'password' => 'hashed',
        ];
    }
}