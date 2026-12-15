<?php

namespace App\Http\Controllers;

use App\Models\Pic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PicController extends Controller
{
    /**
     * Menampilkan daftar PIC.
     */
    public function index(Request $request)
    {
        $query = Pic::with(['creator', 'updater']);

        // Pencarian PIC
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('pic_code', 'like', "%{$search}%")
                    ->orWhere('pic_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter status
        if (in_array($request->status, ['0', '1'], true)) {
            $query->where('status', $request->status);
        }

        $pics = $query->latest('id')
            ->paginate(10)
            ->withQueryString();


        return view('pics.index', compact(
            'pics',
        ));
    }

    /**
     * Menampilkan halaman tambah PIC.
     */
    public function create()
    {
        return view('pics.create');
    }

    /**
     * Menyimpan PIC baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pic_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {

            // Kode sementara yang unik
            $pic = Pic::create(array_merge($validated, [
                'pic_code' => 'TMP-' . bin2hex(random_bytes(12)),
                'status' => true,
            ]));

            // Generate kode berdasarkan ID PIC
            $pic->updateQuietly([
                'pic_code' => 'PIC-' . str_pad(
                    $pic->id,
                    4,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);
        });

        return redirect()
            ->route('pics.index')
            ->with('success', 'Data PIC berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail PIC.
     */
    public function show(Pic $pic)
    {
        $pic->load(['creator', 'updater']);

        return view('pics.show', compact('pic'));
    }

    /**
     * Menampilkan halaman edit PIC.
     */
    public function edit(Pic $pic)
    {
        return view('pics.edit', compact('pic'));
    }

    /**
     * Memperbarui data PIC.
     */
    public function update(Request $request, Pic $pic)
    {
        $validated = $request->validate([
            'pic_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
        ]);

        $pic->update($validated);

        return redirect()
            ->route('pics.index')
            ->with('success', 'Data PIC berhasil diperbarui.');
    }

    /**
     * Menonaktifkan PIC tanpa menghapus data.
     */
    public function destroy(Pic $pic)
    {
        if (!$pic->status) {
            return redirect()
                ->route('pics.index')
                ->with('error', 'PIC sudah dalam status nonaktif.');
        }

        $pic->update([
            'status' => false,
        ]);

        return redirect()
            ->route('pics.index')
            ->with('success', 'PIC berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali PIC.
     */
    public function activate(Pic $pic)
    {
        if ($pic->status) {
            return redirect()
                ->route('pics.index')
                ->with('error', 'PIC sudah dalam status aktif.');
        }

        $pic->update([
            'status' => true,
        ]);

        return redirect()
            ->route('pics.index')
            ->with('success', 'PIC berhasil diaktifkan kembali.');
    }
}