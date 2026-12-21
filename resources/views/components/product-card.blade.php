@props(['product'])

<div class="flex md:block h-full gap-3 rounded-lg border border-slate-600 p-2 bg-white">
    {{-- Small: image on the left. Medium/Large: image on top, full width --}}
    <img src="https://placehold.co/600x400"
         alt="{{ $product['name'] }}"
         class="w-28 h-auto md:w-full rounded-md object-cover shrink-0 self-start">

    <div class="flex-1 md:mt-2">
        {{-- Name left, price right --}}
        <div class="flex justify-between items-start">
            <h3 class="text-sm font-bold">{{ $product['name'] }}</h3>
            <span class="text-sm font-bold">${{ $product['price'] }}</span>
        </div>
        {{-- Description, then category below it --}}
        <p class="text-xs text-gray-500">{{ $product['description'] ?? '' }}</p>
        <p class="text-xs text-gray-500">{{ $product['category'] ?? '' }}</p>
    </div>
</div>