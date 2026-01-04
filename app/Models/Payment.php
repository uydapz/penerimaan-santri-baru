<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'status_payment',
        'bukti_tf',
        'keterangan',
    ];

    public function reg()
    {
        return $this->belongsTo(Registration::class, 'registrations_id');
    }    
}
