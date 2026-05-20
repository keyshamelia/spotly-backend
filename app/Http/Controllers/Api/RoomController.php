<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiMessage;
use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    // GET /api/rooms
    public function index()
{
    try {
        $rooms = Room::orderBy('created_at', 'desc')->get();
        return ApiMessage::success("success", $rooms, 200);
    } catch (\Throwable $th) {
        return ApiMessage::error("Error", $th->getMessage(), 500);
    }
}

public function show($id)
{
    try {
        $room = Room::find($id);
        if (!$room) {
            return ApiMessage::error("Error", "Room not found", 404);
        }
        return ApiMessage::success("success", $room, 200);
    } catch (\Throwable $th) {
        return ApiMessage::error("Error", $th->getMessage(), 500);
    }
}

    // POST /api/rooms
    public function store(Request $request)
    {
        $rules = [
            'name'        => 'required|string|max:255',
            'category_id' => 'nullable|numeric',
            'location'    => 'required|string',
            'description' => 'required|string',
            'price_daily'   => 'required|numeric|min:0',
            'price_monthly' => 'nullable|numeric|min:0',
            'price_yearly'  => 'nullable|numeric|min:0',
            'image_url'   => 'nullable|url',
            'status'      => 'nullable|in:Confirmed,Maintenance,Inactive',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return ApiMessage::error("Validation Error", $validator->errors(), 400);
        }

        try {
            $room = Room::create([
                'name'          => $request->name,
                'category_id'   => $request->category_id,
                'location'      => $request->location,
                'description'   => $request->description,
                'price_daily'   => $request->price_daily,
                'price_monthly' => $request->price_monthly ?? 0,
                'price_yearly'  => $request->price_yearly ?? 0,
                'image_url'     => $request->image_url,
                'status'        => $request->status ?? 'Confirmed',
            ]);

            return ApiMessage::success("success", $room, 201);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }

    // PUT /api/rooms/{id}
    public function update(Request $request, $id)
    {
        $room = Room::find($id);
        if (!$room) {
            return ApiMessage::error("Error", "Room not found", 404);
        }

        $rules = [
            'name'          => 'sometimes|string|max:255',
            'category_id'   => 'sometimes|numeric|exists:categories,id',
            'location'      => 'sometimes|string',
            'description'   => 'sometimes|string',
            'price_daily'   => 'sometimes|numeric|min:0',
            'price_monthly' => 'sometimes|numeric|min:0',
            'price_yearly'  => 'sometimes|numeric|min:0',
            'image_url'     => 'sometimes|nullable|url',
            'status'        => 'sometimes|in:Confirmed,Maintenance,Inactive',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return ApiMessage::error("Validation Error", $validator->errors(), 400);
        }

        try {
            $room->update($request->only([
                'name', 'category_id', 'location', 'description',
                'price_daily', 'price_monthly', 'price_yearly',
                'image_url', 'status',
            ]));

            return ApiMessage::success("success", $room->fresh(), 200);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }

    // DELETE /api/rooms/{id}
    public function destroy($id)
    {
        $room = Room::find($id);
        if (!$room) {
            return ApiMessage::error("Error", "Room not found", 404);
        }

        try {
            $room->delete();
            return ApiMessage::success("success", "Room deleted successfully", 200);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }
}