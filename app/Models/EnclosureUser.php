<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EnclosureUser extends Model
{
    use HasFactory;

    protected $table = 'enclosure_user';  // A pivot tábla neve

    protected $fillable = [
        'user_id',
        'enclosure_id',
    ];
}
