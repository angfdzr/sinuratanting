<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function gantiPassword(Request $request){
        $request->validate([
            'old_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
            // 'password' => Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed',
        ],[
            'old_password.required' => 'Password lama harus diisi',
            'password.required' => 'Password baru harus diisi',
            'password.min' => 'Password baru minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai',
        ]);

        $user = User::find(Auth::id());

        // Check old password
        if(!Hash::check($request->old_password, $user->password)){
            toast('Password lama tidak sesuai', 'error')
                ->position('top-end')
                ->autoClose(3000)
                ->flash();
            return redirect()->route('dashboard');
        }

        // update password
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        toast('Password berhasil diganti', 'success')
            ->position('top-end')
            ->autoClose(3000)
            ->flash();
        return redirect()->route('dashboard');
    }
}
