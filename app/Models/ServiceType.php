<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Eloquent\SoftDeletes;

class ServiceType extends Model
{
    use SoftDeletes;
    protected $connection = 'mongodb';
    protected $collection = 'service_types';
    protected $fillable = ['nama_layanan', 'biaya_jasa', 'estimasi_hari', 'deskripsi'];
    
    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'service_type_id');
    }
}
