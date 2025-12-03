<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Scholarship;
use App\Models\Registrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Scholarship::where('actived', 1)->get();
        return view('user.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'document_ijazah' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'document_kk' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'address' => 'required|string',
        'nik' => 'required|string|max:20',
        'age' => 'required|integer',
        'city' => 'required|string',
        'province' => 'required|string',
        'postal_code' => 'required|string',
        'school_origin' => 'required|string',
        'phone' => 'required|string',
    ]);

    // Simpan file ke storage/public
    $fileIjazah = $request->file('document_ijazah')->store('ijazah', 'public');
    $fileKK = $request->file('document_kk')->store('kk', 'public');

    // Simpan data ke database
    Registrant::create([
        'user_id' => auth()->id(),
        'scholarship_id' => $id,
        'name' => $request->name,
        'email' => $request->email,
        'address' => $request->address,
        'nik' => $request->nik,
        'age' => $request->age,
        'city' => $request->city,
        'province' => $request->province,
        'postal_code' => $request->postal_code,
        'school_origin' => $request->school_origin,
        'phone' => $request->phone,
        'document_ijazah' => $fileIjazah,
        'document_kk' => $fileKK,
        'status' => 'menunggu',
    ]);

    // Redirect ke pengumuman
    return redirect()->route('user.announcements');

}


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Tampilkan detail satu beasiswa
        $category = Scholarship::findOrFail($id);

        return view('user.category.show', compact('category'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }

    // proses submit
    public function registerForm($id)
{
    $category = Scholarship::findOrFail($id);
    return view('user.category.register', compact('category'));
}

}
