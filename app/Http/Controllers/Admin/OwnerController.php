<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'owner')
            ->with('restaurant')
            ->latest()
            ->get();

        return view('admin.owners.index', compact('owners'));
    }

    public function destroy(int $id)
    {
        $owner = User::where('role', 'owner')
            ->findOrFail($id);

        // Prevent admin from deleting themselves accidentally
        $currentUser = Auth::user();

        if ($currentUser && $owner->id === $currentUser->id) {
            return redirect()->route('admin.owners.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $owner->delete();

        return redirect()->route('admin.owners.index')
            ->with('success', 'Owner account deleted successfully.');
    }
}
