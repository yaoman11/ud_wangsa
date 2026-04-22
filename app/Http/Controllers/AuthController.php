<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.auth');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => implode('<br>', $validator->errors()->all())
                ]);
            }
            return back()->withErrors($validator, 'login')->withInput();
        }

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $redirect = '/products';
            if (Auth::user()->role === 'admin') {
                $redirect = route('admin.products.index'); 
            } elseif (Auth::user()->role === 'kurir') {
                $redirect = route('admin.delivery_notes.index');
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'redirect' => $redirect
                ]);
            }
            return redirect($redirect);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah.'
            ]);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ], 'login')->withInput();
    }


    public function showRegister()
    {
        return view('auth.auth');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:100|unique:users',
            'password' => 'required|min:6|confirmed',
            'email' => 'required|email|unique:users',
            'phone_number' => 'required|string|max:100|unique:users',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.unique' => 'Nomor telepon sudah digunakan.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => implode('<br>', $validator->errors()->all())
                ]);
            }
            return back()->withErrors($validator, 'register')->withInput();
        }

        try {
            User::create([
                'name' => $request->name,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'role' => 'kurir',
            ]);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.'
                ]);
            }
            return back()->withErrors([
                'register_error' => 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.',
            ], 'register')->withInput();
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil. Silakan login.'
            ]);
        }

        return redirect('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
