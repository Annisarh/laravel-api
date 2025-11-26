<?php

namespace App\Http\Controllers\api;

use App\Models\Buku;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Buku::orderBy('judul', 'asc')->get();
        return response()->json([
            'status' => true,
            'message' => 'Data ditemukan',
            'data' => $data
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // instansiasi dulu objek buku
        $data = new Buku;
        // rules untuk validator
        $rules = [
            'judul' => 'required|string|min:2',
            'pengarang' => 'required|string',
            'tanggal_publikasi' => 'required|date'
        ];
        $validateData = Validator::make($request->all(), $rules);
        // jika validator tidak terpenuhi
        if ($validateData->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal memasukkan data',
                'data' => $validateData->errors()
            ]);
        }
        $data->judul = $request->judul;
        $data->pengarang = $request->pengarang;
        $data->tanggal_publikasi = $request->tanggal_publikasi;
        // simpan ke database
        $post = $data->save();
        if ($post) {
            return response()->json([
                'status' => true,
                'message' => 'Data berhasil ditambahkan',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal ditambahkan',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Buku::find($id);
        if ($data) {
            return response()->json([
                'status' => true,
                'message' => 'data berhasil ditemukan',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'data tidak ditemukan',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Buku::find($id);
        if (empty($data)) {
            return response()->json([
                'status' => false,
                'message' => 'data gagal ditemukan'
            ], 404);
        }
        // rules untuk validator
        $rules = [
            'judul' => 'required|string|min:2',
            'pengarang' => 'required|string',
            'tanggal_publikasi' => 'required|date'
        ];
        $validateData = Validator::make($request->all(), $rules);
        // jika validator tidak terpenuhi
        if ($validateData->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal memasukkan data',
                'data' => $validateData->errors()
            ]);
        }
        $data->judul = $request->judul;
        $data->pengarang = $request->pengarang;
        $data->tanggal_publikasi = $request->tanggal_publikasi;
        $post = $data->save();
        if ($post) {
            return response()->json([
                'status' => true,
                'message' => 'Data berhasil diupdate',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal diupdate',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Buku::find($id);
        $delete = $data->delete();
        if ($delete) {
            return response()->json([
                'status' => true,
                'message' => 'berhasil dihapus'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'gagal dihapus'
            ]);
        }
    }
}
