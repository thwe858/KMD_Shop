<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Http\Requests\ItemRequest;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items=Item::orderBy('id','DESC')->paginate(2);
        return view('admin.items.index',compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories= Category::all();
        return view('admin.items.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemRequest $request)
    {
        // dd($request);
        $items=Item::create($request->all());
        $file_name=time().'.'.$request->image->extension();
        $upload=$request->image->move(public_path('images/items/'),$file_name);
        if($upload)
            {
                $items->image="/images/items/".$file_name;
            }
        $items->save();
        return redirect()->route('backend.items.index');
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
        $item=Item::find($id);
        $categories=Category::all();
        return view('admin.items.edit',compact('item','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    
public function update(Request $request, string $id)
{
        $item = Item::findOrFail($id);

        // Validation
        $request->validate([
            'code_no' => 'required|unique:items,code_no,' . $id,
            'name' => 'required',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'in_stock' => 'required|integer',
            'description' => 'required',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Update data
        $item->code_no = $request->code_no;
        $item->name = $request->name;
        $item->price = $request->price;
        $item->discount = $request->discount;
        $item->in_stock = $request->in_stock;
        $item->description = $request->description;
        $item->category_id = $request->category_id;

        // Upload new image
        if ($request->hasFile('image')) {

            // Delete old image
            if (!empty($request->old_image) && file_exists(public_path($request->old_image))) {
                unlink(public_path($request->old_image));
            }

            // Save new image
            $file_name = time() . '.' . $request->image->extension();

            $request->image->move(public_path('images/items'), $file_name);

            $item->image = "/images/items/" . $file_name;
        }

        $item->save();

        return redirect()
                ->route('backend.items.index')
                ->with('success', 'Item updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
    {
        $item = Item::findOrFail($id);

        // Check stock
        if ($item->in_stock > 0) {
            return redirect()
                ->route('backend.items.index')
                ->with('error', 'Cannot delete item because stock is available.');
        }

        // Soft Delete
        $item->delete();

        return redirect()
            ->route('backend.items.index')
            ->with('success', 'Item deleted successfully.');
    }
}