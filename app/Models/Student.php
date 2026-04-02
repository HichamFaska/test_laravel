<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'first_name',
    'last_name',
    'email',
    'phone',
    'birth_date',
    'gender',
    'city',
    'address',
    'photo',
    'filiere_id',
])]
class Student extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    #[BelongsTo(Filiere::class)]
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }
}
