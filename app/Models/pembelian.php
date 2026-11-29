<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $fillable = [
        'nobukti', 'idsupplier', 'tgl', 'keterangan'
    ];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'idsupplier');
    }
}
