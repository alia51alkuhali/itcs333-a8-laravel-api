<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class ItemController extends Controller
{
    public function index()
    {
    return response()->json(['data' => Item::all()], 200);
    }
    public function store(Request $request)
    { $validator=Validator::make($request->all(), [
          'name'=> 'required|string|max:255',
         'price' =>'required|numeric|min:0',
            'stock'=> 'sometimes|integer|min:0'
        ]);

        if ($validator->fails()){
          return response()->json(['errors' =>$validator->errors()],422); }
        $item= Item::create($validator->validated());
        return response()->json($item->refresh(), 201);
    }
    public function show(string $id)
    {$item=Item::find($id);

        if (!$item) 
            {
            return response()->json(['error'=> 'Item not found'], 404); }

        return response()->json($item, 200);
    }

    public function update(Request $request, string $id)
    {$item=Item::find($id);

        if (!$item)
    {
     return response()->json(['error' => 'Item not found'], 404);}

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0'
        ]);

        if($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);}

        $item->update($validator->validated());
        return response()->json($item->refresh(), 200);}

    public function destroy(string $id)
    { $item = Item::find($id);

        if(!$item) 
          {
          return response()->json(['error'=> 'Item not found'],404);}
        $item->delete();
        return response()->json(['message' =>'Item deleted'],200);}
}

