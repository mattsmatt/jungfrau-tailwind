<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Season_DateRange extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'seasonId',
        'dateRangeId'
    ];
}
