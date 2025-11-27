<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use Illuminate\Validation\Rule;

class ResidentController extends Controller
{
    public function index(Request $request) 
{
    $residents = Resident::with('user')->get();
    $query = Resident::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('nisn', 'like', "%{$search}%");
    }

    $residents = $query->paginate(10);

    return view('pages.resident.index', [
        'residents' => $residents,
    ]);
}

    public function create() 
    {
        return view('pages.resident.create');
    }

    public function store(Request $request) 
    {
        $validatedData = $request->validate([
            'nisn' => ['required', 'min:16', 'max:16'],
            'name' => ['required', 'max:100'],
            'gender' => ['required', Rule::in('male', 'female')],
            'birth_date' => ['required', 'string'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:50'],
            'phone' => ['nullable', 'max:15'],
            'status' => ['required', Rule::in('active', 'moved', 'passed')],
        ]);

        Resident::create($validatedData);

        return redirect('/resident')->with('success', 'Berhasil menambahkan data');
    }

    public function edit($id) 
    {
        $resident = Resident::findOrFail($id);

        return view('pages.resident.edit', [
            'resident' => $resident,
        ]);
    }

    public function update(Request $request, $id) 
    {
        $validatedData = $request->validate([
            'nisn' => ['required', 'min:16', 'max:16'],
            'name' => ['required', 'max:100'],
            'gender' => ['required', Rule::in('male', 'female')],
            'birth_date' => ['required', 'string'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:50'],
            'phone' => ['nullable', 'max:15'],
            'status' => ['required', Rule::in('active', 'moved', 'deceased')],
        ]);

        Resident::findOrFail($id)->update($validatedData);

        return redirect('/resident')->with('success', 'Berhasil mengubah data');
    }

    public function destroy($id) 
    {
        $resident = Resident::findOrFail($id);
        $resident->delete();

        return redirect('/resident')->with('success', 'Berhasil menghapus data');
    }
}