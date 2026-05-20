<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiMessage;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // GET /api/categories
    public function index()
    {
        try {
            $categories = Category::orderBy('created_at', 'desc')->get();
            return ApiMessage::success("success", $categories, 200);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }

    // POST /api/categories
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return ApiMessage::error("Validation Error", $validator->errors(), 400);
        }

        try {
            $category = Category::create(['name' => $request->name]);
            return ApiMessage::success("success", $category, 201);
        } catch (\Throwable $th) {
            return ApiMessage::error("Error", $th->getMessage(), 500);
        }
    }
}