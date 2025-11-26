<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BukuController extends Controller
{
    public function index()
    {
        // kalau pakai http sudah mengembalikan data array
        // tapi kalau pakai client dari GuzzleHttp maka mengembalikan json
        $response = Http::get('http://127.0.0.1:8000/api/buku');
        // ubah datanya dulu ke collect agar mudah untuk di urutkan, karena data awalnya array
        $datas = collect($response->json()['data'])->sortBy('judul')->values()->all();
        // dd($response['data']);
        return view('index', compact('datas'));
    }

    public function store(Request $request)
    {
        $judul = $request->judul;
        $pengarang = $request->pengarang;
        $tanggal_publikasi = $request->tanggal_publikasi;
        // masukkan kedalam object array
        $parameter = [
            'judul' => $judul,
            'pengarang' => $pengarang,
            'tanggal_publikasi' => $tanggal_publikasi,
        ];
        // dd($parameter);
        $response = Http::post('http://127.0.0.1:8000/api/buku', $parameter);
        // dd($response->json());
        $response = $response->json();
        if ($response['status'] == true) {
            return redirect()->route('buku')->with('success', 'data berhasil ditambahkan');
        } else {
            $errors = $response['data'];
            // dd($errors);
            return redirect()->route('buku')->withErrors($errors)->withInput();
        }
    }

    public function edit(string $id)
    {
        $response = Http::get("http://127.0.0.1:8000/api/buku/$id");
        $response = $response->json();
        if ($response['status'] == true) {
            $data = $response['data'];
            // dd($data);
            return view('index', compact('data'));
        }
        $errors = $response['message'];
        return redirect()->route('buku')->withErrors($errors);
    }

    public function update(Request $request, string $id)
    {
        $judul = $request->judul;
        $pengarang = $request->pengarang;
        $tanggal_publikasi = $request->tanggal_publikasi;
        // masukkan kedalam object array
        $parameter = [
            'judul' => $judul,
            'pengarang' => $pengarang,
            'tanggal_publikasi' => $tanggal_publikasi,
        ];
        // dd($parameter);
        $response = Http::put("http://127.0.0.1:8000/api/buku/$id", $parameter);
        // dd($response->json());
        $response = $response->json();
        if ($response['status'] == true) {
            return redirect()->route('buku')->with('success', 'data berhasil diupdate');
        } else {
            $errors = $response['data'];
            // dd($errors);
            return redirect()->route('buku')->withErrors($errors)->withInput();
        }
    }

    public function destroy(string $id)
    {
        $response = Http::delete("http://127.0.0.1:8000/api/buku/$id");
        // dd($response->json());
        $response = $response->json();
        if ($response['status'] == true) {
            return redirect()->route('buku')->with('success', 'data berhasil didelete');
        } else {
            $errors = $response['message'];
            // dd($errors);
            return redirect()->route('buku')->withErrors($errors)->withInput();
        }
    }
}
