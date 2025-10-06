<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sensor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'api_key',
        'description',
    ];

    public function sensorData(): HasMany
    {
        return $this->hasMany(SensorData::class);
    }

    public function sensorAssigns(): HasMany
    {
        return $this->hasMany(SensorAssign::class);
    }
}
