<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('owner.profile.profile');
    }

    public function updateName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = User::findOrFail(Auth::id());

        $user->update([
            'name' => $request->name,
        ]);

        return redirect()->route('owner.profile')
            ->with('success', 'Name updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = User::findOrFail(Auth::id());

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('owner.profile')
                ->withErrors([
                    'current_password' => 'Current password is incorrect.'
                ])
                ->with('open_password', true);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('owner.profile')
            ->with('success', 'Password updated successfully.')
            ->with('open_password', true);
    }
}
