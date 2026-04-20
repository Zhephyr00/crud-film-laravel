<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::latest()->get();
        return view('films.index', compact('films'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'genre' => 'required',
            'tahun_rilis' => 'required|numeric',
            'sutradara' => 'required'
        ]);

        Film::create($request->all());

        return redirect()->route('films.index')
            ->with('success', 'Film berhasil ditambahkan');
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $request->validate([
            'judul' => 'required',
            'genre' => 'required',
            'tahun_rilis' => 'required|numeric',
            'sutradara' => 'required'
        ]);

        $film->update($request->all());

        return redirect()->route('films.index')
            ->with('success', 'Film berhasil diupdate');
    }

    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Film berhasil dihapus');
    }
}