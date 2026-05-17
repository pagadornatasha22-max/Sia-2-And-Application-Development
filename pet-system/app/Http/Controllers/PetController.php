<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $query = Pet::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('breed_name', 'like', "%$search%")
                  ->orWhere('animal_type', 'like', "%$search%");
        }

        $pets = $query->paginate(5)->withQueryString();

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'breed_name' => 'required',
            'animal_type' => 'required',
            'origin_country' => 'required',
            'lifespan' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/photos', $filename);
            $data['photo'] = $filename;
        }

        Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Pet added successfully!');
    }

    public function show($id)
    {
        $pet = Pet::findOrFail($id);
        return view('pets.show', compact('pet'));
    }

    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'breed_name' => 'required',
            'animal_type' => 'required',
            'origin_country' => 'required',
            'lifespan' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pet = Pet::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('photo')) {
            if ($pet->photo && file_exists(storage_path('app/public/photos/'.$pet->photo))) {
                unlink(storage_path('app/public/photos/'.$pet->photo));
            }
            $file = $request->file('photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/photos', $filename);
            $data['photo'] = $filename;
        }

        $pet->update($data);

        return redirect()->route('pets.index')->with('success','Pet updated successfully!');
    }

    public function destroy($id)
    {
        $pet = Pet::findOrFail($id);
        if($pet->photo && file_exists(storage_path('app/public/photos/'.$pet->photo))){
            unlink(storage_path('app/public/photos/'.$pet->photo));
        }
        $pet->delete();

        return redirect()->route('pets.index')->with('success','Pet deleted successfully!');
    }
}