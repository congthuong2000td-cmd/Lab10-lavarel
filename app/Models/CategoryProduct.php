<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    protected $table = 'tbl_category_product';
    protected $primaryKey = 'category_id';
    protected $fillable = [
        'category_product_keywords', 'category_name', 'slug_category_product',
        'category_desc', 'category_status'
    ];
}
