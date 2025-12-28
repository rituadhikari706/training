<?php

namespace App\Http\Controllers;
use illuminate\Support\Facades\DB;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
 public function categoryList(){
    try {
        // $categories=DB::table("categories")->where('name','like','%ritu%')->get();
        $category = Category::all();
        return view('backend.category-list',['categories'=> $category]);
    } catch (\Throwable $th) {
       return $th->getMessage();
        
    }
 }   
public function categoryForm(){
    try {
        return view('backend.category-form');
    } catch (\Throwable $th) {
        //throw $th;
    }
}

public function categoryEdit($id){
    try {
         $category = Category::find($id);
        return view('backend.category-form',['data'=>$category]);
    } catch (\Throwable $th) {
        //throw $th;
    }
}

public function addUpdateCategory(Request $req){
    try {


        $location='uploads/category/';
        $thumbnail=null;
        if($req->hasFile('thumbnail')){
           $newName=date('Ymdhis').'-category-'.'.'.$req->file('thumbnail')->getClientOriginalExtension();
           $req->file('thumbnail')->move(public_path($location), $newName);
           $thumbnail=$location.$newName;
        }

        ////
        if($req->id>0){
            $category=Category::find($req->id);
            if(!$req->hasFile('thumbnail')){
                if($category->thumbnail!=null){
                    $thumbnail=$category->thumbnail;
                }
              
            
           }
             else{
                    if($category->thumbnail!=null){
                            if(file_exists(public_path($category->thumbnail))){
                                unlink(public_path($category->thumbnail));
                            }
                        }

                }
         }
        ///


        Category::updateOrCreate([
            'id'=>$req->id,
        ],[
            'name'=> $req->name,
            'thumbnail'=> $thumbnail,
        ]);
        return redirect()->route('categoryList');
    } catch (\Throwable $th) {
        //throw $th;
    }
}
    public function deleteCategory($id){
        try {
            $category = Category::find($id);
            $file=$category->thumbnail;
            if($file){
                if(file_exists(public_path())){
                    unlink(public_path($file));
                }
            }
            Category::where('id',$id)->delete();

            return redirect()->back()->with(['success'=>true,'message'=> 'Deleted']);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
