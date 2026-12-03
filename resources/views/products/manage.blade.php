@extends('layouts.app')

@section('title', 'Manage Books')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <h1 class="font-serif text-3xl font-extrabold">Manage Books</h1>
            <p class="text-sm text-cocoa-700/70">Edit or remove books from your store.</p>
        </div>
        <a href="{{ route('products.create') }}" class="px-4 py-2 rounded-lg bg-cocoa-600 hover:bg-cocoa-500 text-beige-50 text-sm font-semibold">+ Add Book</a>
    </div>

    {{-- DASHBOARD SUMMARY --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @foreach ([
            ['Total Books', $stats['total']],
            ['With Covers', $stats['withImages']],
            ['Genres', $stats['categories']],
            ['Out of Stock', $stats['outOfStock']],
        ] as [$label, $value])
            <div class="bg-beige-50 border border-beige-200 rounded-xl p-4">
                <p class="text-xs uppercase tracking-wider font-bold text-cocoa-500">{{ $label }}</p>
                <p class="font-serif text-3xl font-extrabold mt-1">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title..."
               class="flex-1 border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">
        <button class="px-4 py-2 rounded-lg bg-cocoa-600 text-beige-50 text-sm font-semibold">Search</button>
    </form>

    {{-- PRODUCTS TABLE --}}
    <div class="bg-beige-50 border border-beige-200 rounded-xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-beige-200/70 text-xs uppercase tracking-wider text-cocoa-700">
                <tr>
                    <th class="p-3">Cover</th>
                    <th class="p-3">Title</th>
                    <th class="p-3">Genre</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-beige-200">
                @forelse ($products as $product)
                    <tr class="hover:bg-beige-100">
                        <td class="p-3">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                 class="w-12 h-16 object-cover rounded-md border border-beige-200">
                        </td>
                        <td class="p-3">
                            <a href="{{ route('products.show', $product) }}" class="font-semibold hover:underline">{{ $product->name }}</a>
                            @if ($product->author)
                                <p class="text-xs text-cocoa-700/60">{{ $product->author }}</p>
                            @endif
                        </td>
                        <td class="p-3">{{ $product->category->name }}</td>
                        <td class="p-3 font-mono">₱{{ number_format($product->price, 2) }}</td>
                        <td class="p-3 {{ $product->stock == 0 ? 'text-[#8c2f2f] font-bold' : '' }}">{{ $product->stock }}</td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('products.edit', $product) }}" class="font-semibold text-cocoa-600 hover:underline mr-3">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline"
                                  onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-semibold text-[#8c2f2f] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-cocoa-700/60">No books uploaded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
