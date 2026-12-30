<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    // Daftar pelanggan
    public function index()
    {
        $pelanggan = User::with(['profile', 'addresses'])->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    // Form tambah
    public function create()
    {
        return view('pelanggan.create');
    }

    // Simpan data baru ke 3 tabel
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email',
            'password'     => 'required|min:6',
            'phone_number' => 'required|string|max:15',
            'gender'       => 'nullable|in:L,P',
            'full_address' => 'required|string',
        ]);

        // Kalau salah satu gagal, semuanya dibatalkan
        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->profile()->create([
                'phone_number' => $data['phone_number'],
                'gender'       => $data['gender'] ?? null,
            ]);

            $user->addresses()->create([
                'recipient_name' => $data['name'],
                'phone_number'   => $data['phone_number'],
                'full_address'   => $data['full_address'],
            ]);
        });

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan dan alamat berhasil ditambahkan!');
    }

    // Detail satu pelanggan
    public function show($id)
    {
        $pelanggan = User::with(['profile', 'addresses'])->findOrFail($id);
        return view('pelanggan.show', compact('pelanggan'));
    }

    // Form edit
    public function edit($id)
    {
        $pelanggan = User::with(['profile', 'addresses'])->findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // Simpan perubahan
    public function update(Request $request, $id)
    {
        $pelanggan = User::findOrFail($id);

        $data = $request->validate([
            'name'         => 'required|string|max:255',
            // Email boleh sama dengan milik pelanggan ini sendiri
            'email'        => 'required|email|max:255|unique:users,email,' . $pelanggan->id,
            'phone_number' => 'required|string|max:15',
            'gender'       => 'nullable|in:L,P',
            'full_address' => 'required|string',
        ]);

        DB::transaction(function () use ($pelanggan, $data) {
            $pelanggan->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            // Profil diubah kalau ada, dibuat kalau belum ada
            $pelanggan->profile()->updateOrCreate([], [
                'phone_number' => $data['phone_number'],
                'gender'       => $data['gender'] ?? null,
            ]);

            // Yang diedit adalah alamat pertama
            $alamat = $pelanggan->addresses()->oldest('id')->first();
            $pelanggan->addresses()->updateOrCreate(['id' => $alamat?->id], [
                'recipient_name' => $data['name'],
                'phone_number'   => $data['phone_number'],
                'full_address'   => $data['full_address'],
            ]);
        });

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    // Hapus: profil dan alamat ikut terhapus karena cascade
    public function destroy($id)
    {
        $pelanggan = User::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus!');
    }

    // Data alamat pelanggan untuk modul lain
    public function apiCustomers()
    {
        return CustomerAddress::select('id', 'user_id', 'recipient_name', 'full_address')->get();
    }
}