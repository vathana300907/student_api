<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\Request;

class MajorApiController extends Controller
{
    public function index()
    {
        return Major::withCount('students')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|unique:majors,name']);
        return response()->json(Major::create($data), 201);
    }
}