<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = ['nik', 'nama', 'jabatan', 'gaji_pokok'];

    public function allowances(): HasMany
    {
        return $this->hasMany(Allowance::class);
    }
}
