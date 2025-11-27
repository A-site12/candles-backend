<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function signup(Request $request)
    {
        return response()->json([
            "status" => true,
            "message" => "Signup working",
            "data" => $request->all()
        ]);
    }

    public function login(Request $request)
    {
        return response()->json([
            "status" => true,
            "message" => "Login working",
            "data" => $request->all()
        ]);
    }

    public function updateProfile(Request $request)
    {
        return response()->json([
            "status" => true,
            "message" => "Update profile working",
            "data" => $request->all()
        ]);
    }

    public function deleteUser(Request $request)
    {
        return response()->json([
            "status" => true,
            "message" => "Delete working",
            "data" => $request->all()
        ]);
    }

    public function getUser(Request $request)
    {
        return response()->json([
            "status" => true,
            "message" => "Get user working",
            "data" => $request->all()
        ]);
    }
}
