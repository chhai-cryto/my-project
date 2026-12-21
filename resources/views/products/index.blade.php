<section class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Products</h2>

    {{-- 1 col small, 2 cols medium (required), 4 on large --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
        @foreach ($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>

    <div class="mt-6 flex justify-center gap-2">
        @if ($products->onFirstPage())
            <span class="px-3 py-1 border rounded opacity-50">Previous</span>
        @else
            <a href="{{ $products->previousPageUrl() }}" class="px-3 py-1 border rounded">Previous</a>
        @endif

        <span class="px-3 py-1">Page {{ $products->currentPage() }} / {{ $products->lastPage() }}</span>

        @if ($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}" class="px-3 py-1 border rounded">Next</a>
        @else
            <span class="px-3 py-1 border rounded opacity-50">Next</span>
        @endif
    </div>
</section>