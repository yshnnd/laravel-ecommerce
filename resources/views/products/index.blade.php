@extends('layouts.app')

@section('title', 'Shop')

@section('content')
    {{-- EDITORIAL HERO --}}
    <section class="relative overflow-hidden mb-8 rounded-3xl bg-gradient-to-br from-beige-50 via-beige-100 to-beige-200/90 border border-beige-200 p-7 sm:p-11 shadow-card">
        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-beige-200/80 border border-beige-300/60 text-[11px] uppercase tracking-[0.2em] font-bold text-cocoa-600 mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-cocoa-600"></span>
                Curated Reading Room
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-cocoa-900 leading-[1.1]">
                Stories worth <span class="italic font-medium text-cocoa-600">lingering</span> over.
            </h1>
            <p class="mt-4 text-sm sm:text-base text-cocoa-700/85 leading-relaxed max-w-xl">
                Explore handpicked fiction, timeless classics, and contemporary favorites—carefully shelved for your next quiet afternoon.
            </p>

            {{-- QUICK GENRE PILLS --}}
            @if ($categories->count())
                <div class="mt-6 flex flex-wrap items-center gap-2">
                    <a href="{{ route('products.index') }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition border {{ !request('category') ? 'bg-cocoa-700 text-beige-50 border-cocoa-700 shadow-sm' : 'bg-beige-50/90 text-cocoa-700 border-beige-300/80 hover:border-cocoa-500' }}">
                        All Shelves
                    </a>
                    @foreach ($categories as $category)
                        @php
                            $genreUrl = route('products.index', array_merge(request()->except('page'), ['category' => $category->id]));
                            $isSelectedGenre = (string) request('category') === (string) $category->id;
                        @endphp
                        <a href="{{ $genreUrl }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition border {{ $isSelectedGenre ? 'bg-cocoa-700 text-beige-50 border-cocoa-700 shadow-sm' : 'bg-beige-50/90 text-cocoa-700 border-beige-300/80 hover:border-cocoa-500' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- DECORATIVE SHELF ACCENT --}}
        <div class="hidden lg:flex items-end gap-3 absolute right-10 bottom-0 opacity-90 pointer-events-none select-none">
            <div class="w-12 h-44 rounded-t-lg bg-cocoa-700/90 shadow-book border-t border-white/20 flex items-center justify-center">
                <span class="-rotate-90 text-[10px] tracking-[0.25em] uppercase text-beige-200/80 font-semibold whitespace-nowrap">Classics</span>
            </div>
            <div class="w-14 h-52 rounded-t-lg bg-cocoa-500/90 shadow-book border-t border-white/20 flex items-center justify-center">
                <span class="-rotate-90 text-[10px] tracking-[0.25em] uppercase text-beige-50/90 font-semibold whitespace-nowrap">Pahina Ed.</span>
            </div>
            <div class="w-11 h-40 rounded-t-lg bg-beige-400/90 shadow-book border-t border-white/30 flex items-center justify-center">
                <span class="-rotate-90 text-[10px] tracking-[0.25em] uppercase text-cocoa-900/80 font-semibold whitespace-nowrap">Fiction</span>
            </div>
        </div>
    </section>

    {{-- SEARCH + FILTER + SORT --}}
    <form method="GET" action="{{ route('products.index') }}"
          class="bg-beige-50/95 border border-beige-200 rounded-2xl p-3.5 sm:p-4 shadow-card grid gap-3 sm:grid-cols-[1fr_190px_190px_auto] mb-6">
        <div class="relative">
            <svg class="w-4 h-4 text-cocoa-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or author..."
                   class="w-full border border-beige-200 bg-white rounded-xl pl-10 pr-3.5 py-2.5 text-sm placeholder:text-cocoa-700/45 focus:outline-none focus:border-cocoa-500 focus:ring-2 focus:ring-cocoa-500/20 transition">
        </div>

        <select name="category"
                class="border border-beige-200 bg-white rounded-xl px-3.5 py-2.5 text-sm text-cocoa-900 focus:outline-none focus:border-cocoa-500 focus:ring-2 focus:ring-cocoa-500/20 transition">
            <option value="">All Genres</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <select name="sort"
                class="border border-beige-200 bg-white rounded-xl px-3.5 py-2.5 text-sm text-cocoa-900 focus:outline-none focus:border-cocoa-500 focus:ring-2 focus:ring-cocoa-500/20 transition">
            <option value="">Newest Arrivals</option>
            <option value="price_asc"  @selected(request('sort') === 'price_asc')>Price: Low to High</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
            <option value="title"      @selected(request('sort') === 'title')>Title: A–Z</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 sm:flex-initial px-5 py-2.5 rounded-xl bg-cocoa-600 hover:bg-cocoa-700 text-beige-50 text-sm font-semibold shadow-sm transition">
                Search
            </button>
            @if (request()->hasAny(['search', 'category', 'sort']))
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-beige-300 bg-beige-100/70 text-cocoa-800 text-sm font-semibold hover:bg-beige-200 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- RESULTS BAR --}}
    <div class="flex items-center justify-between mb-5">
        <p class="text-xs sm:text-sm font-medium text-cocoa-700/80">
            Showing <span class="font-bold text-cocoa-900">{{ $products->total() }}</span> {{ Str::plural('book', $products->total()) }}
            @if (request('search'))
                for <span class="font-semibold text-cocoa-700">"{{ request('search') }}"</span>
            @endif
        </p>
    </div>

    {{-- PRODUCT GRID --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
        @forelse ($products as $product)
            <a href="{{ route('products.show', $product) }}"
               class="group bg-beige-50 border border-beige-200/90 rounded-2xl overflow-hidden shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                <div class="relative aspect-[3/4] bg-beige-200 overflow-hidden book-spine">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                    {{-- STOCK BADGE --}}
                    @if ($product->stock == 0)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#8c2f2f]/95 backdrop-blur-sm text-white text-[11px] font-bold shadow-sm">
                            Out of Stock
                        </span>
                    @elseif ($product->stock <= 5)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#b8761c]/95 backdrop-blur-sm text-white text-[11px] font-bold shadow-sm">
                            Only {{ $product->stock }} left
                        </span>
                    @endif

                    {{-- GENRE PILL --}}
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-beige-50/95 backdrop-blur-sm text-cocoa-700 text-[10px] uppercase tracking-wider font-bold shadow-sm">
                        {{ $product->category->name }}
                    </span>
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <h3 class="font-serif text-base sm:text-[17px] font-bold text-cocoa-900 leading-snug line-clamp-2 group-hover:text-cocoa-600 transition">
                            {{ $product->name }}
                        </h3>
                        @if ($product->author)
                            <p class="mt-1 text-xs text-cocoa-700/75 truncate">by {{ $product->author }}</p>
                        @endif
                    </div>

                    <div class="pt-2.5 border-t border-beige-200/80 flex items-center justify-between">
                        <span class="font-extrabold text-base text-cocoa-900">₱{{ number_format($product->price, 2) }}</span>
                        <span class="text-xs font-semibold text-cocoa-600 group-hover:translate-x-0.5 transition-transform">
                            View →
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-beige-50 border border-dashed border-beige-300 rounded-3xl py-16 px-6 text-center shadow-card">
                <div class="w-14 h-14 rounded-2xl bg-beige-200/80 text-cocoa-700 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <h2 class="font-serif text-xl font-bold text-cocoa-900">Your shelves are waiting</h2>
                <p class="mt-1.5 text-sm text-cocoa-700/75 max-w-md mx-auto">
                    No books match your current view yet. Start curating your catalog by adding your first title.
                </p>
                <a href="{{ route('products.create') }}"
                   class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-cocoa-600 hover:bg-cocoa-700 text-beige-50 text-sm font-semibold shadow-sm transition">
                    <span>+ Add First Book</span>
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $products->links() }}</div>
@endsection