<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class Season_DateRangeController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->keyword;

        $data = User::when($search, function ($query, $search) {
            return $query->where('email', 'like', "%{$search}%")->orWhere('firstName', 'like', "%{$search}%");
        })->get();

        return view('pages.users.show', [
            'userData' => $data
        ]);
    }

    public function create()
    {
        return view('pages.users.add');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required',
                'email' => 'required',
                'password' => 'required',
            ],
            [
                'name.required' => 'Name must be filled',
                'email.required' => 'Email must be filled',
                'password.required' => 'Password must be filled'
            ]
        );

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('./user')->with('message', 'Successfully inputted user!');
    }

    public function edit($id)
    {
        $data = User::findOrFail($id);

        return view('pages.users.edit', [
            'userData' => $data
        ]);
    }

    public function update($id, Request $request)
    {
        // dd($request->all);

        $request->validate(
            [
                'name' => 'required',
                'email' => 'required',
                'password' => 'required',
            ],
            [
                'name.required' => 'Name must be filled',
                'email.required' => 'Email must be filled',
                'password.required' => 'Password must be filled'
            ]
        );

        // query update data
        User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'updated_at' => now(),
        ]);

        return redirect('./user')->with('message', 'Data successfully edited!');
    }

    public function destroy($id)
    {
        $data = User::findOrFail($id);

        User::where('id', $id)->update([
            'isActive' => false,
            'updated_at' => now(),
        ]);

        return redirect('./user')->with('message', 'Data successfully deleted!');
    }
}
