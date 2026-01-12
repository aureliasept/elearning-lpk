<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nip',
        'phone',
        'position',      // Tambahan
        'birth_place',   // Tambahan
        'birth_date',    // Tambahan
        'is_reguler',    // Tambahan
        'is_karyawan',   // Tambahan
    ];

    protected $casts = [
        'is_reguler' => 'boolean',
        'is_karyawan' => 'boolean',
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}