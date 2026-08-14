<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('ktp', 'like', "%{$search}%")
                  ->orWhere('npwp', 'like', "%{$search}%")
                  ->orWhere('no_kk', 'like', "%{$search}%");
        }

        $clients = $query->latest()->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'peran'             => 'required|in:Pembeli,Penjual',
            'nik'               => 'nullable|string|max:16|unique:clients,nik',
            'tempat_lahir'      => 'nullable|string|max:100',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'nullable|in:Laki-laki,Perempuan',
            'alamat'            => 'nullable|string',
            'agama'             => 'nullable|string|max:50',
            'status_perkawinan' => 'nullable|string|max:50',
            'pekerjaan'         => 'nullable|string|max:100',
            'kewarganegaraan'   => 'nullable|string|max:50',
            'no_kk'             => 'nullable|string|max:16',
            'ktp'               => 'nullable|string|max:16',
            'kk'                => 'nullable|string|max:16',
            'npwp'              => 'nullable|string|max:20',
            'sertifikat'        => 'nullable|string|max:255',
            'pbb_2026'          => 'nullable|string|max:255',
            'status_npwp'       => 'boolean',
        ]);

        $data = $request->except('_token');
        $data['status_npwp'] = $request->has('status_npwp') ? 1 : 0;
        $data['kewarganegaraan'] = $data['kewarganegaraan'] ?? 'WNI';

        Client::create($data);

        return redirect()->route('clients.index')
            ->with('success', 'Data klien berhasil ditambahkan ke dalam sistem.');
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'peran'             => 'required|in:Pembeli,Penjual',
            'nik'               => 'nullable|string|max:16|unique:clients,nik,' . $client->id,
            'tempat_lahir'      => 'nullable|string|max:100',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'nullable|in:Laki-laki,Perempuan',
            'alamat'            => 'nullable|string',
            'agama'             => 'nullable|string|max:50',
            'status_perkawinan' => 'nullable|string|max:50',
            'pekerjaan'         => 'nullable|string|max:100',
            'kewarganegaraan'   => 'nullable|string|max:50',
            'no_kk'             => 'nullable|string|max:16',
            'ktp'               => 'nullable|string|max:16',
            'kk'                => 'nullable|string|max:16',
            'npwp'              => 'nullable|string|max:20',
            'sertifikat'        => 'nullable|string|max:255',
            'pbb_2026'          => 'nullable|string|max:255',
            'status_npwp'       => 'boolean',
        ]);

        $data = $request->except(['_token', '_method']);
        $data['status_npwp'] = $request->has('status_npwp') ? 1 : 0;

        $client->update($data);

        return redirect()->route('clients.index')
            ->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Data klien berhasil dihapus dari sistem.');
    }
}
