<section class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Featured Products</h2>

    {{-- 1 col (small), 2 cols (medium), 4 cols (large) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
        @foreach ($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>