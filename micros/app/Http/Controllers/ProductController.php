<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showPrice(float $basePrice, string $userLevel = 'guest')
    {
        $finalPrice = 0;
        // ---inicio da logica de nogicio misturada ---
        if ($userLevel === 'vip') {
            //clientes vip tem 10% de desconto
            $finalPrice = $basePrice * 0.90;
        } else {
            //cliente normais nao tem desconto
            $finalPrice = $basePrice;
        }
        //---fim da logica de negocio---
        return response()->json([
            'base_price' => $basePrice,
            'user_level' => $userLevel,
            'final_price' => $finalPrice,
         ]);
        }
    }
