<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class IdentityVerificationController extends Controller
{
    public function show()
    {
        return view('auth.identity-verification');
    }

    public function store(Request $request)
    {
        $request->validate([
            // Pakistan CNIC: XXXXX-XXXXXXX-X (13 digits, 2 dashes = 15 chars total)
            'cnic_number' => ['required', 'string', 'regex:/^\d{5}-\d{7}-\d{1}$/'],
            'cnic_front'  => ['required', 'image', 'max:5120'],
            'cnic_back'   => ['required', 'image', 'max:5120'],
        ]);

        $user = Auth::user();

        $updates = ['cnic' => $request->cnic_number];

        if ($request->hasFile('cnic_front')) {
            if ($user->cnic_front_path) {
                Storage::disk('public')->delete($user->cnic_front_path);
            }
            $updates['cnic_front_path'] = $request->file('cnic_front')->store('cnics', 'public');
        }

        if ($request->hasFile('cnic_back')) {
            if ($user->cnic_back_path) {
                Storage::disk('public')->delete($user->cnic_back_path);
            }
            $updates['cnic_back_path'] = $request->file('cnic_back')->store('cnics', 'public');
        }

        $user->update($updates);

        return back()->with('status', 'identity-submitted');
    }
}
