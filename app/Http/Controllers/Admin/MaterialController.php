<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::latest()->paginate(15);
        return view('admin.materials.index', compact('materials'));
    }

    public function create()
    {
        return view('admin.materials.form');
    }

    public function store(Request $request)
    {
        $data = $this->validateMaterial($request);
        Material::create($data);

        return redirect()->route('admin.materials.index')
                         ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.form', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $data = $this->validateMaterial($request);
        $material->update($data);

        return redirect()->route('admin.materials.index')
                         ->with('success', 'Materi diperbarui.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('admin.materials.index')
                         ->with('success', 'Materi dihapus.');
    }

    private function validateMaterial(Request $request): array
    {
        return $request->validate([
            'category' => ['required', Rule::in(['twk', 'tiu', 'tkp'])],
            'title'    => ['required', 'string', 'max:255'],
            'content'  => ['required', 'string'],
        ]);
    }
}