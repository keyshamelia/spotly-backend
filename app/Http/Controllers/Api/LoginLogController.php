<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = LoginLog::with('user:id,name,email,role_id')
            ->orderByDesc('logged_in_at')
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'data'   => $logs,
        ]);
    }
}