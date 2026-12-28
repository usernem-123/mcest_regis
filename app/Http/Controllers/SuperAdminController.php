<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\SystemStatus;
use Illuminate\Validation\Rule;


class SuperAdminController extends Controller
{
    public function getStaff(){
        $staff = User::with('roles')
            ->latest()
            ->paginate(10)
            ->withQueryString();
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
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($val);

        return back()->with('success', 'Staff updated successfully');
    }

    public function deleteStaff(User $user){
        $user->delete();

        return back()->with('success' , 'Staff deleted successfully');
    }
    
    public function assignRole(Request $req, User $user){
        $val=$req->validate([
            'role_ids'=> ['required','array','min:1'],
            'role_ids.*'=>[
                'required',
                'integer',
                'distinct',
                'exists:roles,role_id'
            ],
        ]);
        
        $user->roles()->sync($val['role_ids']);
        
        return back()->with(['success', 'Role updated']);
    }
    
    
    public function sysStatus(){
        $stats = SystemStatus::with('updatedBy')
            ->orderBy('scope_type')
            ->orderBy('scope_key')
            ->get();
            
        return Inertia::render('SuperAdmin/SystemStatus/Index', [
            'status' => $stats
        ]);
    }
    
    public function updateSysStatus(Request $req){
        $val = $req->validate([
           'scope_type' => ['required' , 'in:SYSTEM,MODULE,ROLE'],
           'scope_key' => ['required' , 'string' , 'max:255'],
           'status' => ['required' , 'in:OPERATIONAL,MAINTENANCE,DOWN'],
           'message' => ['nullable','string'] 
        ]);
        
        SystemStatus::updateOrCreate(
            [
                'scope_type' => $val['scope_type'],
                'scope_key' => $val['scope_key']   
            ],
            [
                'status' => $val['status'],
                'message' => $val['message'] ?? null,
                'updated_by' => $req->user()->id,
            ]
        );
        
        return back()->with(['success', 'System status updated']);
    }
    
    
}
