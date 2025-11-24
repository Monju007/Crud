<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request) 
    {
        // Start Query
        $query = User::query();

        // SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        // SORTING
        $sort = $request->sort ?? 'id';
        $order = $request->order ?? 'asc';

        $query->orderBy($sort, $order);

        // PAGINATION
        $users = $query->paginate(5);

        return view('users', compact('users'));
    }

    public function store(Request $request) 
    {
        User::create($request->all());
        return redirect()->back()->with('success', 'User added successfully!');
    }

    public function edit($id) 
    {
        $user = User::find($id);
        return view('edit', compact('user'));
    }

    public function update(Request $request, $id) 
    {
        $user = User::find($id);
        $user->update($request->all());
        return redirect('/')->with('success', 'User updated successfully!');
    }

    public function destroy($id) 
    {
        User::destroy($id);
        return redirect()->back()->with('success', 'User deleted successfully!');
    }
}
