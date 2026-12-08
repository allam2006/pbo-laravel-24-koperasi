<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle user authentication and redirect by role.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        return $user->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('member.dashboard'));
    }

    /**
     * Show the member registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new cooperative member account.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'member',
            ]);

            Member::create([
                'user_id' => $user->id,
                'member_code' => $this->generateMemberCode(),
                'nik' => $validated['nik'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'join_date' => now()->toDateString(),
                'status' => 'active',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('member.dashboard')
            ->with('success', 'Pendaftaran anggota berhasil! Selamat datang di Koperasi Simpan Pinjam.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Generate a sequential member code (e.g., KOP-0006).
     */
    private function generateMemberCode(): string
    {
        $latestMember = Member::orderByDesc('id')->first();
        $nextNumber = 1;

        if ($latestMember !== null) {
            $parts = explode('-', $latestMember->member_code);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('KOP-%04d', $nextNumber);
    }
}
