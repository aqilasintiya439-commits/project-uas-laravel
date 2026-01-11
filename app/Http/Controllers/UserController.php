<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
   public function index()
   {
         $users = User::all();
         confirmDelete('Hapus data user ini?');
         return view('users.index', compact('users'));
   }
   public function store(Request $request)
   {    
        $id = $request->id;
         $request->validate([
             'name' => 'required',
             'email' => 'required|email|unique:users,email,' . $id,
              
         ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
        
         ]);

        $newRequest = $request->all();

        if (!$id) {
            $newRequest['password'] = Hash::make('12345678');
        } 
        User::updateOrCreate(['id' => $id], $newRequest);
        // Tambahkan kurung () pada toast dan perbaiki typo penulisan route
        toast()->success('Data user berhasil disimpan'); 
        return redirect()->route('users.index');    
   }
   public function gantiPassword(Request $request)
   {

    $request->validate([
        'old_password' => 'required',
        'password' => 'required|min:8|confirmed',
        //'password' => [Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
    ],[
        'old_password.required' => 'Password lama harus diisi',
        'password.required' => 'Password baru harus diisi',
        'password.min' => 'Password baru minimal 8 karakter',
        'password.confirmed' => 'Konfirmasi password tidak sesuai',
    ]);
    $user = User::find(auth()->user()->id);
    
    if (!Hash::check($request->old_password, $user->password)) {
        toast()->error('Password lama tidak sesuai');
        return redirect()->route('users.index');
    }

    $user->update([
        'password' => Hash::make($request->password)
    ]);

    toast()->success('Password berhasil diubah');
    return redirect()->route('dashboard');
    }
    public function destroy(String $id){
    $user = User::find($id);


        if (Auth::id() === $user->id) {
    toast()->error('Anda tidak dapat menghapus akun yang sedang login');
    return redirect()->route('users.index');
}

$user->delete();
toast()->success('Data user berhasil dihapus');
return redirect()->route('users.index');

    
}
}