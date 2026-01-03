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

    // Relationship: Admin created by Super Admin
    public function creator()
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    // Relationship: Telecallers created by this Admin
    public function telecallers()
    {
        return $this->hasMany(AdminUser::class, 'created_by')->where('role', 'telecaller');
    }

    // Get telecaller limit based on plan
    public function getTelecallerLimit()
    {
        switch ($this->plan) {
            case 'free':
                return 2;
            case 'premium_1':
                return 5;
            case 'premium_2':
                return PHP_INT_MAX; // No limit
            default:
                return 2;
        }
    }

    // Check if admin can create more telecallers
    public function canCreateTelecaller()
    {
        $currentCount = $this->telecallers()->count();
        $limit = $this->getTelecallerLimit();
        return $currentCount < $limit;
    }
}
