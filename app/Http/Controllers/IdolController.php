<?php

namespace App\Http\Controllers;

use App\Models\Idol;
use App\Models\Band;
use Illuminate\Http\Request;

class IdolController extends Controller
{
    public function index()
    {
        $idols = Idol::with('band')->get();
        return view('idols.index', compact('idols'));
    }

    public function create()
    {
        $bands = Band::all();
        return view('idols.create', compact('bands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idl_bnd_id' => 'required|exists:bands,id',
            'idl_name' => 'required|string|max:255',
            'idl_age' => 'required|integer|min:1',
            'idl_position' => 'required|string|max:255',
            'idl_nation' => 'required|string|max:255',
        ]);

        Idol::create([
            'idl_bnd_id' => $request->idl_bnd_id,
            'idl_name' => $request->idl_name,
            'idl_age' => $request->idl_age,
            'idl_position' => $request->idl_position,
            'idl_nation' => $request->idl_nation,
        ]);

        return redirect()->route('idols.index')
                         ->with('success', 'เพิ่มข้อมูลสำเร็จ');
    }

    // ✅ เพิ่มตรงนี้
    public function show($id)
    {
        $idol = Idol::with('band')->findOrFail($id);
        return view('idols.show', compact('idol'));
    }

    public function edit($id)
    {
        $idol = Idol::findOrFail($id);
        $bands = Band::all();
        return view('idols.edit', compact('idol', 'bands'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idl_bnd_id' => 'required|exists:bands,id',
            'idl_name' => 'required|string|max:255',
            'idl_age' => 'required|integer|min:1',
            'idl_position' => 'required|string|max:255',
            'idl_nation' => 'required|string|max:255',
        ]);

        $idol = Idol::findOrFail($id);

        $idol->update([
            'idl_bnd_id' => $request->idl_bnd_id,
            'idl_name' => $request->idl_name,
            'idl_age' => $request->idl_age,
            'idl_position' => $request->idl_position,
            'idl_nation' => $request->idl_nation,
        ]);

        return redirect()->route('idols.index')
                         ->with('success', 'แก้ไขข้อมูลสำเร็จ');
    }

    public function destroy($id)
    {
        Idol::destroy($id);

        return redirect()->route('idols.index')
                         ->with('success', 'ลบข้อมูลสำเร็จ');
    }
}