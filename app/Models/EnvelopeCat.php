<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnvelopeCat extends Model
{
    protected $table = 'envelope_cats';

    protected $fillable = ['category', 'cap', 'rolls', 'note'];

    protected $casts = ['cap' => 'decimal:2', 'rolls' => 'boolean'];
}
