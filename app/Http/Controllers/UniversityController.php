<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;

class UniversityController extends Controller
{
public function index()
{
    $universities = University::latest()->get();
    return view('universities.index', compact('universities'));
}

    public function create()
    {
        return view('create');
    }

public function store(Request $request)
{
    $validatedData = $request->validate([
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'university_name' => 'required|string|max:255',
        'start_of_registration' => 'required|string', 
        'registration_requirements' => 'required|string',
        'seat_link' => 'nullable|url',
        'tuition_fee_link' => 'nullable|url',
        'required_certificates_link' => 'nullable|url',
        'registration_link' => 'nullable|url',
    ]);

    if ($request->hasFile('logo')) {
        $imageName = time().'.'.$request->logo->extension();
        $request->logo->move(public_path('images'), $imageName);
        $validatedData['logo'] = $imageName;
    }

    University::create($validatedData);

    return redirect()->route('universities.index')->with('success', 'University added successfully!');
}
}