<?php

namespace App\Http\Controllers\backend;

use App\Models\Product;
use App\Models\Catagory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;

class ProductController extends Controller
{
    function index()
    {
        return view('backend.products.index');
    }

    function create()
    {
        $categories = Catagory::where('status', true)->latest()->select('id', 'title')->get();

        return view('backend.products.create', compact('categories'));
    }

    function store(Request $request)
    {

        $request->validate([
            'title' => 'required|unique:products',
             'catagory_id' => 'required|exists:catagories,id',

            'featured_img' => 'required|image|mimes:jpg,jpeg,png,gif,webp',
            'gallaryimg.*' => 'nullable|mimes:png,jpg,webp',

        ],[
            'gallaryimg.*.mimes' => 'The gallary image must be a file of type: png, jpg.',

        ]);

        $fileName = str()->slug($request->title) .uniqid() .'.'. $request->featured_img->extension();
        
      $featured_img =  $request->featured_img->storeAs('products', $fileName, 'public');


        //* gallary image store
        $gallaryimges = [];
        if(count($request->gallaryimg ?? []) > 0){
            foreach($request->gallaryimg as $img){
               $fileName = str()->slug($request->title) .uniqid().'.'.$img->extension();
              $gallaryimges[] = $img->storeAs('products', $fileName, 'public');

            }
        }



        Product::create([
            'catagory_id' => $request->catagory_id,
            'title' => $request->title,
            'slug' => str()->slug($request->title),
            'sku' => $request->sku,
            'price' => $request->price,
            'selling_price' => $request->selling_price,
            'short_details' => $request->short_details,
            'long_details' => $request->long_details,
            'addtional_info' => $request->addtional_info,
            'category_id' => $request->category_id,
            'featured_img' => $featured_img ?? '',
            'gallaryimg' => json_encode($gallaryimges ?? [] )
,
        ]);

        return to_route('products.index')->with('message',[
            'res'=> 'Product Added Successfully!',
            'type' => 'success',
        ]
        
    );


        
    }
}
