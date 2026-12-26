<?php

namespace App\Http\Controllers;

use App\Models\Flavor;
use Illuminate\Http\Request;

class FlavorController extends Controller
{
    public function index()
    {
        $flavors = Flavor::orderBy('name')->get();
        return view('flavors.index', compact('flavors'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:flavors,name',
        ]);
        Flavor::create([
            'name' => trim($validated['name']),
        ]);
        return redirect()
            ->route('dashboard')
            ->with('success', 'Flavor added successfully!');
    }
    public function destroy(Flavor $flavor)
    {
        $flavor->delete();
        return redirect()
            ->route('dashboard')
            ->with('success', 'Flavor deleted successfully!');
    }
}
