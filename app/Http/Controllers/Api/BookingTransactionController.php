<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorBookingTransactionRequest;
use App\Http\Resources\Api\BookingTransactionResource;
use App\Models\BookingTransaction;
use App\Models\OfficeSpace;
use DateTime;
use Illuminate\Http\Request;

class BookingTransactionController extends Controller
{

    public function booking_details(Request $request)
    {
        $request->validate([
            'phone_number' => 'required',
            'booking_trx_id' => 'required|string',
        ]);

        $booking = BookingTransaction::where('booking_trx_id', $request->booking_trx_id)
            ->where('phone_number', $request->phone_number)
            ->with(['officeSpace', 'officeSpace.city'])
            ->first();

        if (!$booking) {
            return response()->json([
                'message' => 'Booking transaction not found',
            ], 404);
        }

        return(new BookingTransactionResource($booking));
    }

    public function store(StorBookingTransactionRequest $request)
    {
        $validatedData = $request->validated();
        $officeSpace = OfficeSpace::find($validatedData['office_space_id']);

        $validatedData['is_paid'] = false;
        $validatedData['booking_trx_id'] = BookingTransaction::generateUniqueTrxId();
        $validatedData['duration']= $officeSpace->duration;
        $validatedData['ended_at'] = (new DateTime($validatedData['started_at']))->modify("+{$officeSpace->duration} days")->format('Y-m-d');

        $bookingTransaction = BookingTransaction::create($validatedData);

        $bookingTransaction->load('officeSpace');
        return(new BookingTransactionResource($bookingTransaction));

    }
}
