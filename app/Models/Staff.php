<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = ['name', 'pin', 'roles'];

    protected $hidden = ['pin'];

    protected function casts(): array
    {
        return ['roles' => 'array'];
    }

    protected static function booted(): void
    {
        static::saving(function (Staff $staff) {
            if ($staff->isDirty('pin') && ! str_starts_with((string) $staff->pin, '$2y$')) {
                $staff->pin = Hash::make($staff->pin);
            }
        });
    }

    public function orders()
    {
        return $this->hasMany(OrderRecord::class, 'assigned_to');
    }
}
