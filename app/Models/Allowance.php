<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Allowance extends Model
{
    public const JENIS = ['transport', 'makan', 'jabatan'];

    protected $fillable = ['employee_id', 'jenis', 'nominal'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
