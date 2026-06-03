<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookshelf;

class BookshelfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $dataRak= Bookshelf::orderBy('id', 'asc')->get();
        return view('shelf.index', compact('dataRak'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('shelf.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = $request->validate([
            'code'=>'required|string|min:1',
            'name'=>'required|string|max:255',
        ]);

        Bookshelf::create($validate);
        return redirect()->route('shelf')->with('Succes,','data rak berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $dataRak= Bookshelf::findOrFail($id);
        return view('shelf.edit', compact('dataRak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validate = $request->validate([
            'code'=>'required|string|min:1',
            'name'=>'required|string|max:255',
        ]);

        Bookshelf::where('id', $id)->update($validate);
        return redirect()->route('shelf')->with('Succes,','data rak berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $dataRak = Bookshelf::findOrfail($id);
        $dataRak->delete();

        return redirect()->route('shelf')->with('Succes,','data rak berhasil di hapus');
    }
}
