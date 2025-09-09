<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'ida',
        'modelo',
        'tripulacao',
        'prefixo',
        'datafab',
        'foto'
    ];
}