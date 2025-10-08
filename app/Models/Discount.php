<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'discountPercent',
        'discountName',
        'description',
        'isActive',
        'deletedAt',
    ];
}
