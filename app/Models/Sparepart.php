<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Eloquent\SoftDeletes;

class Sparepart extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'spareparts';

    protected $fillable = [
        'kode_part',
        'nama_part',
        'kategori',
        'harga',
        'stok',
        'stok_minimum',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
        ];
    }
}