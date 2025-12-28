<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use illuminate\Support\Facades\DB;
use App\Models\Category;

use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Catch_;




class SubcategoryController extends Controller
{public function subCategoryList(){
       try {
        // $categories=DB::table("categories")->where('name','like','%ritu%')->get();
        $subcategory = SubCategory::all();
        return view('backend.subcategory-list',['subcategories'=> $subcategory]);
       } catch (\Throwable $th) {
       return redirect()->back()->with(['success'=>false,'message', $th->getMessage()]);
        
      }
 }   
public function subCategoryForm(){
    try {
        $categories = Category::all();
        return view('backend.subcategory_form',['categories'=>$categories]);
    } catch (\Throwable $th) {
        // return $th->getMessage();
          return redirect()->back()->with(['success'=>false,'message', $th->getMessage()]);
    }
}

public function categoriesApi(){
    try {
        $categories = Category::all();
        return ['categories'=>$categories,'success'=>true];
    } catch (\Throwable $th) {
        // return $th->getMessage();
         ['success'=>false,'message', $th->getMessage()];
    }
}








public function addUpdateSubcategory(Request $req, $category_id){
    try {
        $location = 'uploads/subcategory/';
        $thumbnail = null;

        if($req->hasFile('thumbnail')){
            $newName = date('YmdHis') . '-subcategory.' . $req->file('thumbnail')->getClientOriginalExtension();
            $req->file('thumbnail')->move(public_path($location), $newName);
            $thumbnail = $location . $newName;
        }

        if($req->id > 0){
            $subcategory = Subcategory::find($req->id);
            if($subcategory){
                if(!$req->hasFile('thumbnail')){
                    $thumbnail = $subcategory->thumbnail; // Keep old thumbnail
                } else {
                    if($subcategory->thumbnail && file_exists(public_path($subcategory->thumbnail))){
                        unlink(public_path($subcategory->thumbnail)); // Delete old file
                    }
                }
            }
        }

        Subcategory::updateOrCreate(
            ['id' => $req->id],
            [
                'name' => $req->name,
                'thumbnail' => $thumbnail,
                'category_id' => $category_id,
            ]
        );

        return redirect()->route('subcategoryList')
                         ->with(['success' => true, 'message' => 'Subcategory saved successfully']);

    } catch (\Throwable $th) {
        \Log::error($th); // Log the error
        return redirect()->back()
                         ->with(['success' => false, 'message' => 'Something went wrong']);
    }
}





public function deletesubcategory($category_id){
    try {
        $subcategory = Subcategory::find($category_id);

        if($subcategory){
          
            if($subcategory->thumbnail && file_exists(public_path($subcategory->thumbnail))){
                unlink(public_path($subcategory->thumbnail));
            }

            $subcategory->delete();
        }

        return redirect()->back()->with(['success' => true, 'message' => 'Deleted successfully']);

    } catch (\Throwable $th) {
        
        //throw $th;
    }
  }
}
