<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image',
            'note' => 'nullable',
            'status' => 'required|in:available,unavailable'
        ]);

        // ตั้งชื่อไฟล์
        $imageName = time() . '.' . $request->image->extension();

        // เก็บไฟล์ใน storage/app/public/images
        $request->image->storeAs('public/images', $imageName);

        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $imageName,
            'note' => $request->note,
            'status' => $request->status
        ]);

        return redirect()->route('main')->with('success', 'เพิ่มสินค้าสำเร็จ!');


    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'note' => 'nullable',
            'status' => 'required|in:available,unavailable'
        ]);

        $product = Product::findOrFail($id);

        // ถ้ามีอัปโหลดรูปใหม่
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/images', $imageName);
            $product->image = $imageName;
        }

        // อัปเดตข้อมูลอื่น
        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'note' => $request->note ?? '-', // 👈 ใส่ default ถ้าไม่มี note
            'status' => $request->status,
        ]);

        $product->save();

        return redirect()->route('main')->with('success', 'อัปเดตสินค้าสำเร็จ!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // ถ้ามีรูปอยู่ใน storage ก็ลบด้วย
        if ($product->image && file_exists(storage_path('app/public/images/' . $product->image))) {
            unlink(storage_path('app/public/images/' . $product->image));
        }

        $product->delete();

        return redirect()->route('main')->with('success', 'ลบสินค้าสำเร็จ!');
    }


}
