<?php

namespace App\Http\Controllers;
use App\Models\Product;

use App\Http\Resources\ProductResource;

use Illuminate\Http\Request;

class ApiController extends Controller
{
public function index()
{
    return [
        'products' => ProductResource::collection(
            Product::with('category')->get()
        )
    ];
}
    public function store(Request $request)
{
    $validated = $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'required|string|max:100',
    'pdDate' => 'required|date',
    'type' => 'required|string',
    'picture' =>'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
    'price' => 'required|integer',
    'CatID' => 'required|integer|max:100'

        ]);
        $file = $request->file('picture'); 
        $fileInfo = [
    'original_name' => $file->getClientOriginalName(),
    'extension' => $file->getClientOriginalExtension(),
    'mime_type' => $file->getMimeType(),
    'size' => $file->getSize(),
    'is_valid' => $file->isValid() ];
    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

    $validated['picture'] = $fileName;
    $file->move(public_path('pictures'),$fileName);
    $product = Product::create($validated);
    
    return response()->json(['success' => true], 200);
}
    public function show($id)
{
    $product = Product::with('category')->findOrFail($id);

    return ['product'=> ProductResource::make($product)];
}

//     public function update(Request $request, $id)
// {
//     $product=Product::find($id);
//     $product->update($request->all());
//     return response()->json($product, 200);
// }
//     public function destroy($id)
// {
//     $product = Product::find($id);
//     $product->delete();
//     return response()->json(null);
// }
    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    // map type back to DB format
    if ($request->type === 'Unit') {
        $request->merge(['type' => 'U']);
    } elseif ($request->type === 'Weight') {
        $request->merge(['type' => 'W']);
    }

    // handle optional image
    if ($request->hasFile('picture')) {
        $file = $request->file('picture');
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('pictures'), $fileName);
        $product->picture = $fileName;
    }

    // update other fields safely
    $product->update($request->except('picture'));

    return response()->json(['success' => true]);
}
    public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return response()->json(['success' => true]);
}


}
