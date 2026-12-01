<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'service_orders';

    public const BIAYA_PRIORITAS = [
        1 => 0,
        3 => 25000,
        5 => 50000,
    ];

    public const LABEL_URGENSI = [
        1 => 'Reguler',
        3 => 'Prioritas',
        5 => 'Express',
    ];

    protected $fillable = [
        'kode_servis',
        'customer_id',
        'user_id',
        'service_type_id',
        'nama_perangkat',
        'keluhan',
        'tanggal_masuk',
        'estimasi_selesai',
        'tanggal_selesai',
        'tanggal_diambil',
        'biaya_jasa',
        'total_sparepart',
        'biaya_prioritas',
        'total_biaya',
        'status',
        'urgensi',
        'ketersediaan_part',
    ];

    protected function casts(): array
    {
        return [
            'biaya_jasa' => 'integer',
            'total_sparepart' => 'integer',
            'biaya_prioritas' => 'integer',
            'total_biaya' => 'integer',
            'urgensi' => 'integer',
            'ketersediaan_part' => 'integer',
        ];
    }

    public static function hitungBiayaPrioritas(int $urgensi): int
    {
        return self::BIAYA_PRIORITAS[$urgensi] ?? 0;
    }

    public function getLabelUrgensiAttribute(): string
    {
        return self::LABEL_URGENSI[(int) $this->urgensi] ?? 'Reguler';
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id')->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(ServiceOrderItem::class, 'service_order_id');
    }
}