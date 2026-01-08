<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:User,email,' . auth()->id(),
            'phone' => 'required|string|max:20',
        ]);

        $user = auth()->user();
        $user->update([
            'fullName' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->route('profile')->with('success', 'Profil bilgileriniz güncellendi.');
    }
} 