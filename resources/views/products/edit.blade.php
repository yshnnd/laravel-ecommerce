@extends('layouts.app')

@section('title', 'Edit ' . $product->name)

@section('content')
    <h1 class="font-serif text-3xl font-extrabold mb-1">Edit Book</h1>
    <p class="text-sm text-cocoa-700/70 mb-6">Update the details below. Choose a new cover only if you want to replace it.</p>

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
          class="bg-beige-50 border border-beige-200 rounded-2xl p-6 grid sm:grid-cols-2 gap-4">
        @csrf
        @method('PUT')

        @include('products._form', ['product' => $product])

        <div class="sm:col-span-2 flex gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2 rounded-lg bg-cocoa-600 hover:bg-cocoa-500 text-beige-50 text-sm font-semibold">
                Save Changes
            </button>
            <a href="{{ route('products.show', $product) }}" class="px-5 py-2 text-sm font-semibold text-cocoa-700/70 hover:underline">Cancel</a>
        </div>
    </form>
@endsection
