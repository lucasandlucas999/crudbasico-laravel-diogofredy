<?php

namespace App\Actions;

use App\Models\Product;
use Illuminate\Support\Facades\Log;

class RegisterProduct
{
    /**
     * Create a new class instance.
     */
    public function execute($request){
        Product::create($request->validated());
        Log::info("Producto nuevo creado, datos del producto: ".$request->name);

    }
}
