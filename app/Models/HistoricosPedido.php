<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoricosPedido extends Model
{
    public $timestamps = false;

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'data   ' => 'datetime',
    ];

}
