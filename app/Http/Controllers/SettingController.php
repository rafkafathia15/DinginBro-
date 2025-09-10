<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan');
    }

    // Ganti password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'=>'required',
            'new_password'=>'required|min:6|confirmed',
        ]);

        $user = auth()->user();
        if(!Hash::check($request->current_password, $user->password)){
            return back()->withErrors(['current_password'=>'Password lama salah']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success','Password berhasil diubah!');
    }

    // Ganti username/email
    public function updateUsernameEmail(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255|unique:users,name,' . $user->id,
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    return redirect()->back()->with('success', 'Username & Email berhasil diperbarui!');
}


    // Ganti role (admin/user)
    public function updateRole(Request $request)
    {
        $request->validate(['role'=>'required|in:admin,user']);

        $user = auth()->user();
        $user->role = $request->role;
        $user->save();

        return back()->with('success','Hak akses berhasil diubah!');
    }

    // Ganti foto profil
    public function updateProfilePic(Request $request)
    {
        $request->validate(['avatar'=>'required|image|max:2048']);

        $user = auth()->user();

        if($user->avatar && Storage::exists($user->avatar)){
            Storage::delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        return back()->with('success','Foto profil berhasil diubah!');
    }

    // Ganti logo sistem
    public function updateLogo(Request $request)
{
    $request->validate([
        'logo' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    ]);

    $user = auth()->user();

    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('avatars'), $filename);

        $user->logo = 'avatars/' . $filename;
        $user->save();
    }

    return redirect()->back()->with('success', 'Logo aplikasi berhasil diupdate!');
}


}
