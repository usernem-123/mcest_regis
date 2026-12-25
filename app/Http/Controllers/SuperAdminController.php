<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SuperAdminController extends Controller
{
    public function getStaff(){
        $staff = User::with('roles')
            ->latest()
            ->pagitate(10);
        return Inertia::render('SuperAdmin/Staff/Index', [
            'staff' => $staff,
        ]);
    }

    public function storeStaff(Request $req){
        $validated = $req->validate([
            'name' => ['required' , 'string' , 'max:255' ],
            'email' => ['required' , 'email' , 'unique:users,email'],
            'password' => ['required', Password::defaults()]
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'])
        ]);

        return back()->with('success' , 'Staff account created successfully');
    }

    public function updateStaff(Request $req , User $user){
        $val = $req->validate([
            'name' => ['required','string', 'max:255'],
            'email'=> [
                'required',
                'email',
                'unique:users,email' . $user->id,
            ],
        ]);

        $user->update($val);

        return back()->with('success', 'Staff updated successfully');
    }

    public function deleteStaff(User $user){
        $user->delete();

        return back()->with('success' , 'Staff deleted successfully');
    }
}
