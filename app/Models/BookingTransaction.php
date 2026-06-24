<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingTransaction extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function officeSpace()
    {
        return $this->belongsTo(OfficeSpace::class);
    }

    public static function generateUniqueTrxId(): string
    {
        do {
            $trxId = 'FO' . mt_rand(100000, 999999);
        } while (self::where('booking_trx_id', $trxId)->exists());

        return $trxId;
    }
}
