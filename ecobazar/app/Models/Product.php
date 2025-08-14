<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = [
    
    'title',
    'catagory_id',  
    'featured_img',
       
    'slug',
    'status',
    'stock',
    'sku',
    'price',
    'selling_price',
    'short_details',
    'long_details',
    'addtional_info',


];


   
    
}
