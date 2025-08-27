<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;

class CertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $certificates = Certificate::all();
        return view('admin.certificates.index', compact('certificates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.certificates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $data = $request->validate([
                'image' => 'required|image|mimes:jpg,jpeg,png,gif',
                'title' => 'required',
            ]);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('certificates', 'public');
            }
            Certificate::create($data);
            return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil ditambahkan');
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
        $certificate = Certificate::findOrFail($id);
        return view('admin.certificates.edit', compact('certificate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $certificate = Certificate::findOrFail($id);
            $data = $request->validate([
                'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
                'title' => 'required',
            ]);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('certificates', 'public');
            }
            $certificate->update($data);
            return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $certificate = Certificate::findOrFail($id);
        $certificate->delete();
        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil dihapus');
    }
}
