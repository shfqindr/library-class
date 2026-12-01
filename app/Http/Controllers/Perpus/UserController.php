<?php

namespace App\Http\Controllers\Perpus;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    /**
     * Tampilkan daftar user 
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        // Optional: filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Optional: search nama / email
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $users = $query
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('perpus.users.index', compact('users'));
    }

    /**
     * edit password
     */

    public function editProfile()
{
    return view('profile.edit'); 
    // pastikan path view kamu sesuai
}
public function updateProfile(Request $request)
{
    $user = auth()->user();

    // UPDATE DATA PROFIL
    if ($request->filled('name') || $request->filled('email')) {

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    // UPDATE PASSWORD
    if ($request->filled('password')) {

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama salah'
            ]);
        }

        $user->update([
            'password' => bcrypt($request->password)
        ]);

        return back()->with('success', 'Password berhasil diubah');
    }

    return back();
}
    /**
     * Reject user
     */
public function reject($id)
{
    $user = User::findOrFail($id);

    $user->update([
        'status' => 'rejected'
    ]);

    return back()->with('success', 'User berhasil direject');
}

    /**
     * Hapus mahasiswa
     */
    public function destroy($id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        // Prevent admin deleting themselves (safety)
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return back()->with('success', 'user berhasil dihapus.');
    }

    public function approve($id)
{
    $user = User::where('role', 'user')->findOrFail($id);

    if ($user->status === 'approved') {
        return back()->with('error', 'User sudah diapprove.');
    }

    $user->status = 'approved';
    $user->save();

    return back()->with('success', 'User berhasil diapprove.');
}


}