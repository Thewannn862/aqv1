<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    protected $table = 'data_sensor';

    public $timestamps = false;

    protected $fillable = [
        'ppm',
        'suhu',
        'kelembaban',
        'waktu',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];
}
