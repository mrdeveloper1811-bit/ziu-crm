<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class AdminUser extends Model
{
    /** @use HasFactory<\Database\Factories\AdminUserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'admin_users';

    protected $fillable = [
        'name',
        'email',
        'contact_no',
        'password',
        'role',
        'plan',
        'created_by'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Automatically hash the password when setting it
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
