<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'stationSourceId',
        'stationDestinationId',
        'deletedAt',
        'isActive'
    ];
}
