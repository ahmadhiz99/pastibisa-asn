<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $category  = $request->query('category');
        $materials = Material::when($category, fn($q) => $q->byCategory($category))
                             ->orderBy('category')
                             ->orderBy('title')
                             ->paginate(12);

        return view('user.materials.index', compact('materials', 'category'));
    }

    public function show(Material $material)
    {
        return view('user.materials.show', compact('material'));
    }
}