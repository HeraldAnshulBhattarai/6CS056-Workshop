<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
    ];

    // Cast date of birth into a date object
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    // Calculate student's age automatically
    protected function age(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->date_of_birth
                ? $this->date_of_birth->age
                : null,
        );
    }
}
