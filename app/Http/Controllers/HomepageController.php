<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;
use App\models\SubCategory;

class HomepageController extends Controller
{
    public function index(){
        $categories = Category::all();
        $subCategories = SubCategory::all();
        return view("frontend.index",["categories"=>$categories,'subCategories'=>$subCategories]);

    }


}
