<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Existing methods tetap sama
    public function index()
    {
        $users = User::all()->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'username' => $u->username,
        ]);
        return inertia('users/index', ['users' => $users]);
    }

    public function create()
    {
        return inertia('users/create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Staf berhasil ditambahkan!');
    }

    public function edit()
    {
        $users = User::all()->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'username' => $u->username,
        ]);
        return inertia('users/edit', ['users' => $users]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('users.edit')->with('success', 'Staf berhasil diupdate!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index')->with('success', 'Staf berhasil dihapus!');
    }

    public function delete()
    {
        $users = User::all()->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'username' => $u->username,
        ]);
        return inertia('users/delete', ['users' => $users]);
    }

    // ========== NEW API METHODS FOR AllUser PAGE ==========

    /**
     * API: Get all users with pagination and search
     */
    public function apiIndex(Request $request)
    {
        $query = User::query();

        $search = strtolower($request->query('search', ''));
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(username) LIKE ?', [$like]);
            });
        }

        $total = $query->count();

        $users = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $data = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i') : '-',
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $limit,
            'last_page' => ceil($total / $limit),
        ]);
    }

    /**
     * API: Delete user
     */
    public function apiDestroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if (auth()->id() == $id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus akun sendiri'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }
}