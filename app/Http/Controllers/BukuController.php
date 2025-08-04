<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $data = Buku::when($search, function ($q) use ($search) {
            $q->where('judul', 'like', "%$search%");
        })->get();

        return view('buku.index', compact('data'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required',
            'penulis' => 'required',
            'tahun'   => 'required|numeric',
            'cover'   => 'image|mimes:jpg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $cover = $request->file('cover')->store('cover', 'public');
        }

        Buku::create([
            'judul'   => $request->judul,
            'penulis' => $request->penulis,
            'tahun'   => $request->tahun,
            'cover'   => $cover ?? null,
        ]);

        return redirect()->route('buku.index');
    }

    public function exportPDF()
    {
        $data = Buku::all();
        $pdf = Pdf::loadView('buku.export', compact('data'));
        return $pdf->download('buku.pdf');
    }

    // Nanti tambahkan edit, update, destroy jika dibutuhkan
}
