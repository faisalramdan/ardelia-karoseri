<?php

namespace App\Http\Controllers;

use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    /**
     * Menampilkan Website Setting.
     */
    public function index()
    {
        $setting = WebsiteSetting::with([
            'creator',
            'updater',
        ])->first();

        // Buat konfigurasi awal jika belum tersedia
        if (!$setting) {
            $setting = WebsiteSetting::create([
                'name' => config('app.name'),
            ]);

            $setting->load(['creator', 'updater']);
        }

        return view('website-settings.index', compact('setting'));
    }

    /**
     * Memperbarui Website Setting.
     */
    public function update(Request $request)
    {
        $setting = WebsiteSetting::first();

        if (!$setting) {
            $setting = WebsiteSetting::create([
                'name' => config('app.name'),
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],

            'website_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'footer_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'mimes:jpg,jpeg,png,webp,ico', 'max:1024'],
        ], [
            'name.required' => 'Nama website wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'website_logo.image' => 'Website Logo harus berupa gambar.',
            'footer_logo.image' => 'Footer Logo harus berupa gambar.',
            'favicon.mimes' => 'Format favicon harus JPG, PNG, WEBP, atau ICO.',
        ]);

        // Update informasi website
        $setting->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        // Upload Website Logo
        $this->uploadImage(
            $request,
            $setting,
            'website_logo'
        );

        // Upload Footer Logo
        $this->uploadImage(
            $request,
            $setting,
            'footer_logo'
        );

        // Upload Favicon
        $this->uploadImage(
            $request,
            $setting,
            'favicon'
        );

        return redirect()
            ->route('website-settings.index')
            ->with('success', 'Website Setting berhasil diperbarui.');
    }

    /**
     * Upload dan mengganti gambar.
     */
    private function uploadImage(
        Request $request,
        WebsiteSetting $setting,
        string $field
    ): void {
        if (!$request->hasFile($field)) {
            return;
        }

        // Hapus file lama jika tersedia
        if ($setting->{$field}) {
            Storage::disk('public')->delete($setting->{$field});
        }

        // Simpan file baru
        $path = $request->file($field)
            ->store('website-settings', 'public');

        $setting->update([
            $field => $path,
        ]);
    }
}