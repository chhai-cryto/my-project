<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $response = Http::get(config('services.product_api.url') . '/products');
        $all = collect($response->successful() ? ($response->json('data') ?? $response->json()) : []);

        $perPage = 8;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $products = new LengthAwarePaginator(
            $all->forPage($page, $perPage)->values(),
            $all->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string',
            'price'       => 'required|numeric',
            'category'    => 'required|string',
            'description' => 'nullable|string',
        ]);

        $response = Http::post(config('services.product_api.url') . '/products', $data);

        if ($response->successful()) { // any HTTP 2xx
            return redirect()->route('products.create')
                ->with('success', 'New product saved successfully.');
        }

        return redirect()->route('products.create')
            ->withInput()
            ->with('error', 'Failed to save product.');
    }
}