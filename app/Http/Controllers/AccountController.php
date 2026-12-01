<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function editProfile(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->isDesa()) {
            return redirect()->route('desa.profile.edit');
        }

        $penyalur = $user->isPenyalur() ? $user->penyalur : null;

        return view('account.profile', compact('user', 'penyalur'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($user->isPenyalur()) {
            $penyalur = $user->penyalur;
            if (!$penyalur) {
                return redirect()->route('onboarding.profile');
            }

            $validated = $request->validate([
                'nama_penyalur' => ['required', 'string', 'max:100'],
                'kapasitas_tangki_liter' => ['required', 'integer', 'min:100', 'max:100000'],
                'no_telepon' => ['required', 'string', 'max:20'],
                'status' => ['nullable', 'in:aktif,nonaktif'],
            ], [
                'nama_penyalur.required' => 'Nama lembaga / mitra penyalur wajib diisi.',
                'kapasitas_tangki_liter.required' => 'Kapasitas tangki armada wajib diisi.',
                'kapasitas_tangki_liter.min' => 'Kapasitas tangki minimal 100 liter.',
                'no_telepon.required' => 'Nomor telepon operasional wajib diisi.',
            ]);

            $penyalur->update([
                'nama_penyalur' => $validated['nama_penyalur'],
                'kapasitas_tangki_liter' => (int) $validated['kapasitas_tangki_liter'],
                'no_telepon' => $validated['no_telepon'],
                'status' => $validated['status'] ?? $penyalur->status,
            ]);

            return redirect()->route($this->dashboardRouteFor($user))
                ->with('success', 'Profil armada penyalur berhasil diperbarui.');
        }

        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        return redirect()->route($this->dashboardRouteFor($user))
            ->with('success', 'Profil akun berhasil diperbarui.');
    }

    public function editSettings(): View
    {
        $user = auth()->user();

        return view('account.settings', compact('user'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'required_with:current_password', 'string', 'min:6', 'confirmed'],
        ], [
            'phone.required' => 'No. Telepon Akun wajib diisi.',
            'current_password.required_with' => 'Kata sandi saat ini wajib diisi untuk mengganti kata sandi.',
            'password.required_with' => 'Kata sandi baru wajib diisi jika kata sandi saat ini diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $hasPasswordChange = !empty($validated['password']);
        $hasPhoneChange = $validated['phone'] !== $user->phone;

        if (!$hasPasswordChange && !$hasPhoneChange) {
            return redirect()->route('account.settings')
                ->with('info', 'Tidak ada perubahan data yang disimpan.');
        }

        if ($hasPasswordChange) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withInput()->withErrors([
                    'current_password' => 'Kata sandi saat ini tidak sesuai.',
                ]);
            }
            $user->password = $validated['password'];
        }

        $user->phone = $validated['phone'];
        $user->save();

        return redirect()->route($this->dashboardRouteFor($user))
            ->with('success', 'Pengaturan akun berhasil diperbarui.');
    }

    private function dashboardRouteFor($user): string
    {
        if ($user->isBpbd()) {
            return 'admin.dashboard';
        }

        if ($user->isPenyalur()) {
            return 'penyalur.dashboard';
        }

        return 'desa.dashboard';
    }
}
