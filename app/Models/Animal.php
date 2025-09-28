<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Animal extends Model
{
    /** @use HasFactory<\Database\Factories\AnimalFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id',
        'created_at',
        'updated_at',
        'name',
        'species',
        'is_predator',
        'born_at',
        'deleted_at',
        'image_path',
        'enclosure_id',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'string',
            'species' => 'string',
            'is_predator' => 'boolean',
            'born_at' => 'timestamp',
            'deleted_at' => 'timestamp',
            'image_path' => 'string',
        ];
    }

    public function enclosure() {
        return $this->belongsTo(Enclosure::class, 'enclosure_id');
    }
}
