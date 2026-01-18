<?php

namespace App\Http\Controllers;

use App\Models\Drone;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil drone yang statusnya available
        $drones = Drone::where('status', 'available')->with('category')->get();
        return view('user.dashboard', compact('drones'));
    }

    public function show($id)
    {
        $drone = Drone::with('category')->findOrFail($id);
        return view('user.drone_detail', compact('drone'));
    }
}