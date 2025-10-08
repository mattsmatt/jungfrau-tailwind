<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'stationName',
        'stationCode',
        'description',
        'isActive',
        'deletedAt'
    ];
}
