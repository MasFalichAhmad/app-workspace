<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'customers';

    protected $fillable = [
        'nama',
        'no_hp',
        'email',
        'alamat',
    ];
}