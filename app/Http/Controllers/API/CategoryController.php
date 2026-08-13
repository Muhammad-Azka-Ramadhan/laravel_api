<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Category::with('product')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(),[
            "name" => "required|string|max:50"
        ]);

        if($validator->fails()){
            return response()->json([
                "message" => "Validation failed",
                "errors" => $validator->errors()
            ]);
        }
        $data = Category::create($validator->validate());
        return response()->json([
            "message" => "Category created successfully",
            "data" => $data
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = Category::with('product')->find($id);
        if(!$data){
            return response()->json([
                'message' => 'data not found'
            ]);
        }
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $category = Category::findOrFail($id);
        if(!$category){
            return response()->json([
                'message' => 'data not found'
            ]);
        }
        $validator = Validator::make($request->all(),[
            "name" => "required|string|max:50"
        ]);

        if($validator->fails()){
            return response()->json([
                "message" => "Validation failed",
                "errors" => $validator->errors()
            ]);
        }
        $category->update($validator->validated());

        return response()->json([
            "message" =>"Category updated successfully",
            "data" => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Category::findOrFail($id);
        if(!$category){
            return response()->json([
                "message" => "data not found", 
            ]);
        }
        $category->delete();
        return response()->json([
            "message" => "Category deleted successfully",
        ]);
    }
}
