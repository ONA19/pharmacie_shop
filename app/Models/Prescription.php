<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_name',
        'prescribed_at',
        'medications_text',
        'file_path',
        'original_filename',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'prescribed_at' => 'date',
        ];
    }
}
