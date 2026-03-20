<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Greetings;

class GreetingController extends Controller
{
    // Ambil semua ucapan
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Greetings::all()
        ]);
    }

    // Ambil 1 ucapan berdasarkan ID atau latest jika tidak ada ID spesifik
    public function show($id = null)
    {
        $greeting = $id ? Greetings::findOrFail($id) : Greetings::latest()->first();

        return response()->json([
            'success' => true,
            'data' => $greeting
        ]);
    }

    // Update ucapan dari backend/admin
    public function update(Request $request, $id)
    {
        $greeting = Greetings::findOrFail($id);

        $greeting->update([
            'title' => $request->title,
            'message' => $request->message,
            'from' => $request->from
        ]);

        return response()->json([
            'success' => true,
            'data' => $greeting
        ]);
    }

    // Tambah ucapan baru
    public function store(Request $request)
    {
        $greeting = Greetings::create([
            'title' => $request->title,
            'message' => $request->message,
            'from' => $request->from
        ]);

        return response()->json([
            'success' => true,
            'data' => $greeting
        ], 201);
    }

    // Hapus ucapan
    public function destroy($id)
    {
        $greeting = Greetings::findOrFail($id);
        $greeting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Greeting deleted successfully'
        ]);
    }
}

