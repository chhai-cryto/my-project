<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $response = Http::get(config('services.product_api.url') . '/products');
        $all = $response->successful() ? ($response->json('data') ?? $response->json()) : [];
        $products = array_slice($all, 0, 4);

        return view('home', compact('products'));
    }
}