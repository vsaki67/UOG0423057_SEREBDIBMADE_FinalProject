<?php

namespace App\Http\Controllers\Admin;

use Yajra\DataTables\Facades\DataTables;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ArtisanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $artisans = User::where('role', 'artisan')
                ->select(['id', 'name', 'email', 'role', 'created_at'])
                ->orderBy('created_at', 'desc');

            return DataTables::of($artisans)
                ->addColumn('action', function($artisan) {
                    return '
                        <button class="btn btn-sm btn-primary edit-btn" data-id="'.$artisan->id.'">Edit</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="'.$artisan->id.'">Delete</button>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.artisans');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            // 'phone' => 'nullable|string|max:20', // Not in table
            // 'address' => 'nullable|string', // Not in table
        ]);

        $artisan = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'artisan',
            // 'phone' => $request->phone, // Not in table
            // 'address' => $request->address, // Not in table
        ]);

        return response()->json(['message' => 'Artisan created successfully!']);
    }

    public function edit($id)
    {
        $artisan = User::where('role', 'artisan')->findOrFail($id);
        return response()->json($artisan);
    }

    public function update(Request $request, $id)
    {
        $artisan = User::where('role', 'artisan')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$artisan->id,
            'password' => 'nullable|string|min:8',
            // 'phone' => 'nullable|string|max:20', // Not in table
            // 'address' => 'nullable|string', // Not in table
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            // 'phone' => $request->phone, // Not in table
            // 'address' => $request->address, // Not in table
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $artisan->update($data);

        return response()->json(['message' => 'Artisan updated successfully!']);
    }

    public function destroy($id)
    {
        $artisan = User::where('role', 'artisan')->findOrFail($id);
        $artisan->delete();
        return response()->json(['message' => 'Artisan deleted successfully!']);
    }
}
