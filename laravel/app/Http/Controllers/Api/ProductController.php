<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return Product::where('is_active', true)
            ->with(['category', 'prices.qualityGrade'])
            ->get();
    }
}
