<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relasi: 1 user bisa punya 1 data customer
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    // Relasi: 1 user (admin) bisa punya banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'admin_id');
    }
}