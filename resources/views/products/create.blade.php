<section class="container mx-auto p-4 max-w-md">
    <h2 class="text-xl font-bold mb-4">Add new product</h2>

    @if (session('success'))
        <div class="mb-3 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-3 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" class="space-y-3">
        @csrf
        <input name="name" value="{{ old('name') }}" placeholder="Name" class="w-full border rounded p-2" required>
        <input name="price" type="number" step="0.01" value="{{ old('price') }}" placeholder="Price" class="w-full border rounded p-2" required>
        <input name="category" value="{{ old('category') }}" placeholder="Category" class="w-full border rounded p-2" required>
        <textarea name="description" placeholder="Description" class="w-full border rounded p-2">{{ old('description') }}</textarea>
        <button type="submit" class="px-4 py-2 rounded bg-slate-800 text-white">Save product</button>
    </form>
</section>