<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enclosure extends Model
{
    /** @use HasFactory<\Database\Factories\EnclosureFactory> */
    use HasFactory;

    protected $fillable = [
        'id',
        'created_at',
        'updated_at',
        'name',
        'limit',
        'feeding_at'
    ];

    protected function casts(): array
    {
        return [
            'name' => 'string',
            'limit' => 'integer',
            'feeding_at' => 'string',
        ];
    }

    public function users() {
        return $this->belongsToMany(User::class);
    }
    public function animals() {
        return $this->hasMany(Animal::class, 'enclosure_id');
    }
}
