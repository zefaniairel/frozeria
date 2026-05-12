<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
        $query->where('category_id', $request->category);
        }

        $items = $query->get();
        $categories = Category::all();

        //statistik
        $totalBarang = Item::count();
        $totalKategori = Category::count();
        $stokMenipis = Item::where('stock', '<', 20)->count();
        $stokHabis = Item::where('stock', 0)->count();

        return view('items.index', compact('items', 'stokMenipis', 'stokHabis', 'categories', 'totalBarang', 'totalKategori'));    }

    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $photoName = null;

        // Upload foto
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');

            $photoName = time() . '.' . $photo->getClientOriginalExtension();

            $photo->move(public_path('images'), $photoName);
        }

        // Simpan ke database
        Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'stock' => $request->stock ?? 0,
            'price' => $request->price,
            'purchase_price' => $request->purchase_price,
            'unit' => $request->unit,
            'size' => $request->size,
            'min_stock' => $request->min_stock,
            'location' => $request->location,
            'description' => $request->description,
            'photo' => $photoName
        ]);

        return redirect('/');
    }

    public function edit($id)
    {
    $item = Item::findOrFail($id);
    $categories = Category::all();

    return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
    $item = Item::findOrFail($id);

    $photoName = $item->photo;

    // Jika upload foto baru
    if ($request->hasFile('photo')) {

        $photo = $request->file('photo');

        $photoName = time() . '.' . $photo->getClientOriginalExtension();

        $photo->move(public_path('images'), $photoName);
    }

    $item->update([
        'name' => $request->name,
        'category_id' => $request->category_id,
        'stock' => $request->stock,
        'price' => $request->price,
        'purchase_price' => $request->purchase_price,
        'unit' => $request->unit,
        'size' => $request->size,
        'min_stock' => $request->min_stock,
        'location' => $request->location,
        'description' => $request->description,
        'photo' => $photoName
    ]);

    return redirect('/');
}

    public function show($id)
    {
    $item = Item::with('category')->findOrFail($id);
    return view('items.show', compact('item'));
    }

    public function destroy($id)
    {
    $item = Item::findOrFail($id);

    // hapus foto kalau ada
    if ($item->photo && file_exists(public_path('images/' . $item->photo))) {
        unlink(public_path('images/' . $item->photo));
    }

    $item->delete();

    return redirect('/');
}
}