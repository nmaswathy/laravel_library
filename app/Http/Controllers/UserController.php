<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{   

    public function index()
    {
        return view('index');
    }

    public function logfun()
    {
        return view('login');
    }

    public function regfun()
    {
        return view('register');
    }
    public function adduser( Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:3|',
            'phone' => 'nullable',
            'role' => 'required',
            'image' => 'nullable'
        ]);

        // Create a new user instance and save to the database
        $user = new User();
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->password = bcrypt($validatedData['password']);
        $user->phone = $validatedData['phone'] ?? null;
        $user->role = $validatedData['role'];
        // Handle file upload if an image is provided
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $user->image = $filename;
        }
        $user->save();

        // Redirect to a desired route with a success message

        if ($user) {
            return redirect()->route('home')->with('success', 'User registered successfully!');
        } else {
            return redirect()->back()->with('error', 'Registration failed. Please try again.');
    }
    }
    public function viewusers()
    {
        $users = User::all(); //select * from users
        return view('viewusers', compact('users'));
    }

    public function edit($id)
    {
        $user = User::find($id);

        return view('edituser', compact('user'));
    }

public function update(Request $request)
{
   $request->validate([ 
        'id' => 'required|exists:users,id',
       'name' => 'required|string|max:100',
       'email' => 'required|string|email|max:100|email',
       'phone' => 'nullable',
       'role' => 'required',
       'image' => 'nullable|image'
   ]);
    $user = User::find($request->id);
    $user-> update([        
       'name' => $request->name,
       'email' => $request->email,
       'phone' => $request->phone,
       'role' => $request->role,
   ]);
   if ($request->hasFile('image')) {
       $file = $request->file('image');
       $filename = time() . '_' . $file->getClientOriginalName();
       $file->move(public_path('uploads'), $filename);
       $user->image = $filename;
        
}
    $user->save();  
   return redirect()->route('view.users')->with('success', 'User updated successfully.');
    }

public function deleteuser($id)
{
   $user = User::find($id);
   if ($user) {
       $user->delete();
       return redirect()->route('view.users')->with('success', 'User deleted successfully.');
   } else {
       return redirect()->route('view.users')->with('error', 'User not found.');
    }

}

    public function dashboard()
    {
        return view('add_book');
    }
        
}