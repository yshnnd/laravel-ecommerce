@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-cocoa-600 hover:underline">← Back to Shop</a>

    <div class="mt-4 grid md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] gap-8 bg-beige-50 border border-beige-200 rounded-2xl p-6">
        <div class="aspect-[3/4] rounded-xl overflow-hidden bg-beige-200 border border-beige-200">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        </div>

        <div class="flex flex-col">
            <span class="self-start px-3 py-1 rounded-full bg-beige-200 text-xs font-bold uppercase tracking-wider text-cocoa-600">
                {{ $product->category->name }}
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-extrabold mt-3">{{ $product->name }}</h1>
            @if ($product->author)
                <p class="mt-1 text-cocoa-700/80">by <span class="font-semibold">{{ $product->author }}</span></p>
            @endif

            <p class="mt-4 text-3xl font-bold text-cocoa-700">₱{{ number_format($product->price, 2) }}</p>

            <p class="mt-2 text-sm font-semibold">
                @if ($product->stock == 0)
                    <span class="text-[#8c2f2f]">● Out of stock</span>
                @elseif ($product->stock <= 5)
                    <span class="text-[#c98a2b]">● Only {{ $product->stock }} left</span>
                @else
                    <span class="text-[#4f6b2c]">● In stock ({{ $product->stock }})</span>
                @endif
            </p>

            <div class="mt-6">
                <h2 class="font-serif text-lg font-bold mb-2">About this book</h2>
                <p class="text-cocoa-900/85 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
            </div>

            <div class="mt-auto pt-8 flex gap-3">
                <a href="{{ route('products.edit', $product) }}"
                   class="px-5 py-2 rounded-lg bg-cocoa-600 hover:bg-cocoa-500 text-beige-50 text-sm font-semibold">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}"
                      onsubmit="return confirm('Delete this book?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-5 py-2 rounded-lg border border-[#8c2f2f] text-[#8c2f2f] hover:bg-[#8c2f2f] hover:text-white text-sm font-semibold">Delete</button>
                </form>
            </div>
        </div>
    </div>

    @if ($related->count())
        <h2 class="font-serif text-2xl font-bold mt-10 mb-4">More in {{ $product->category->name }}</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
            @foreach ($related as $item)
                <a href="{{ route('products.show', $item) }}" class="bg-beige-50 border border-beige-200 rounded-xl overflow-hidden hover:shadow-md transition">
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="aspect-[3/4] w-full object-cover">
                    <div class="p-3">
                        <h3 class="font-serif font-bold text-sm line-clamp-2">{{ $item->name }}</h3>
                        <p class="text-sm font-bold text-cocoa-700 mt-1">₱{{ number_format($item->price, 2) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
