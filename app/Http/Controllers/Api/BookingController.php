<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiMessage;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    // GET /api/bookings
    // Kalau admin → return semua booking
    // Kalau customer → return booking milik user yang login aja
    public function index()
    {
        try {
            $user = Auth::user();

            $query = Booking::with(['room', 'user'])->orderBy('created_at', 'desc');

            // role_id 1 = admin, role_id 2 = customer — sesuaikan dengan setup lo
            if ($user->role_id !== 1) {
                $query->where('user_id', $user->id);
            }

            $bookings = $query->get();

            return ApiMessage::success("success", $bookings, 200);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }

    // POST /api/bookings
    public function store(Request $request)
    {
        $rules = [
            'room_id'        => 'required|numeric|exists:rooms,id',
            'customer_name'  => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'pricing_type'   => 'required|in:harian,bulanan,tahunan',
            'qty'            => 'required|numeric|min:1',
            'total_price'    => 'required|numeric|min:0',
        ];

        $messages = [
            'room_id.exists'   => 'Room tidak ditemukan.',
            'pricing_type.in'  => 'pricing_type harus: harian, bulanan, atau tahunan.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return ApiMessage::error("Validation Error", $validator->errors(), 422);
        }

        try {
            // Hitung start_date & end_date di backend — jangan percaya FE
            $startDate = now()->toDateString();
            $endDate   = match ($request->pricing_type) {
                'harian'  => now()->addDays($request->qty)->toDateString(),
                'bulanan' => now()->addMonths($request->qty)->toDateString(),
                'tahunan' => now()->addYears($request->qty)->toDateString(),
            };

            $booking = Booking::create([
                'user_id'        => Auth::id(), // wajib dari token, bukan request body
                'room_id'        => $request->room_id,
                'customer_name'  => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'pricing_type'   => $request->pricing_type,
                'qty'            => $request->qty,
                'start_date'     => $startDate,
                'end_date'       => $endDate,
                'total_price'    => $request->total_price,
                'status'         => 'pending', // lowercase — konsisten dengan enum di migration
            ]);

            return ApiMessage::success("Booking berhasil dibuat.", $booking->load('room'), 201);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }

    // PATCH /api/bookings/{id}/status
    // Satu endpoint untuk semua perubahan status — lebih fleksibel dari confirm/reject terpisah
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,confirmed,rejected,cancelled',
        ]);

        if ($validator->fails()) {
            return ApiMessage::error("Validation Error", $validator->errors(), 422);
        }

        $booking = Booking::find($id);
        if (!$booking) {
            return ApiMessage::error("Error", "Booking tidak ditemukan.", 404);
        }

        try {
            $booking->update(['status' => $request->status]);
            return ApiMessage::success("Status berhasil diupdate.", $booking->fresh()->load('room'), 200);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }

    // DELETE /api/bookings/{id}
    // Pakai softDelete — data ga beneran ilang dari DB
    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return ApiMessage::error("Error", "Booking tidak ditemukan.", 404);
        }

        try {
            $booking->delete(); // softDelete karena model pakai use SoftDeletes
            return ApiMessage::success("Booking berhasil dihapus.", null, 200);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }
}

// namespace App\Http\Controllers\Api;

// use App\Helpers\ApiMessage;
// use App\Http\Controllers\Controller;
// use App\Models\Booking;
// use App\Models\Room;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Validator;

// class BookingController extends Controller
// {
//     // GET /api/bookings
//     public function index()
//     {
//         try {
//             $bookings = Booking::with(['room', 'user'])
//                 ->orderBy('created_at', 'desc')
//                 ->get();
//             return ApiMessage::success("success", $bookings, 200);
//         } catch (\Throwable $th) {
//             return ApiMessage::error("Error", $th->getMessage(), 500);
//         }
//     }

//     // POST /api/bookings  ← dipanggil dari CustomerPage React
//     public function store(Request $request)
//     {
//         $rules = [
//             'room_id'        => 'required|numeric|exists:rooms,id',
//             'customer_name'  => 'required|string|max:255',
//             'customer_phone' => 'required|string|max:20',
//             'pricing_type'   => 'required|in:harian,bulanan,tahunan',
//             'qty'            => 'required|numeric|min:1',
//             'total_price'    => 'required|numeric|min:0',
//         ];

//         $messages = [
//             'room_id.exists'       => 'Room not found',
//             'pricing_type.in'      => 'pricing_type must be: harian, bulanan, or tahunan',
//         ];

//         $validator = Validator::make($request->all(), $rules, $messages);
//         if ($validator->fails()) {
//             return ApiMessage::error("Validation Error", $validator->errors(), 400);
//         }

//         try {
//             $room = Room::find($request->room_id);

//             $booking = Booking::create([
//                 'room_id'        => $request->room_id,
//                 'user_id'        => auth()->id() ?? null, // null jika customer belum login
//                 'customer_name'  => $request->customer_name,
//                 'customer_phone' => $request->customer_phone,
//                 'pricing_type'   => $request->pricing_type,
//                 'qty'            => $request->qty,
//                 'total_price'    => $request->total_price,
//                 'status'         => 'Pending',
//                 'date'           => now()->toDateString(),
//             ]);

//             return ApiMessage::success("success", $booking->load('room'), 201);
//         } catch (\Throwable $th) {
//             return ApiMessage::error("Error", $th->getMessage(), 500);
//         }
//     }

//     // PATCH /api/bookings/{id}/confirm
//     public function confirm($id)
//     {
//         $booking = Booking::find($id);
//         if (!$booking) {
//             return ApiMessage::error("Error", "Booking not found", 404);
//         }

//         try {
//             $booking->update(['status' => 'Confirmed']);
//             return ApiMessage::success("success", $booking->fresh(), 200);
//         } catch (\Throwable $th) {
//             return ApiMessage::error("Error", $th->getMessage(), 500);
//         }
//     }

//     // PATCH /api/bookings/{id}/reject
//     public function reject($id)
//     {
//         $booking = Booking::find($id);
//         if (!$booking) {
//             return ApiMessage::error("Error", "Booking not found", 404);
//         }

//         try {
//             $booking->update(['status' => 'Rejected']);
//             return ApiMessage::success("success", $booking->fresh(), 200);
//         } catch (\Throwable $th) {
//             return ApiMessage::error("Error", $th->getMessage(), 500);
//         }
//     }

//     // DELETE /api/bookings/{id}
//     public function destroy($id)
//     {
//         $booking = Booking::find($id);
//         if (!$booking) {
//             return ApiMessage::error("Error", "Booking not found", 404);
//         }

//         try {
//             $booking->delete();
//             return ApiMessage::success("success", "Booking deleted", 200);
//         } catch (\Throwable $th) {
//             return ApiMessage::error("Error", $th->getMessage(), 500);
//         }
//     }
// }