<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    // POST /api/payments
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer',
            'amount'   => 'required|numeric|min:0',
            'method'   => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $payment = Payment::create([
            'order_id' => $request->order_id,
            'amount'   => $request->amount,
            'method'   => $request->method,
            'status'   => 'SUCCESS',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment created successfully',
            'data'    => $payment
        ], 201);
    }

    // GET /api/payments/{id}
    public function show($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $payment
        ], 200);
    }

    // GET /api/payments/order/{orderId}
    public function getByOrder($orderId)
    {
        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found for this order'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $payment
        ], 200);
    }
}
