@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <h1 class="font-serif text-3xl font-extrabold mb-1">Add a New Book</h1>
    <p class="text-sm text-cocoa-700/70 mb-6">Fill in the details and upload the cover photo.</p>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
          class="bg-beige-50 border border-beige-200 rounded-2xl p-6 grid sm:grid-cols-2 gap-4">
        @csrf

        @include('products._form')

        <div class="sm:col-span-2 flex flex-wrap gap-3 pt-2">
            <button type="submit" name="add_another" value="1"
                    class="px-5 py-2 rounded-lg bg-cocoa-600 hover:bg-cocoa-500 text-beige-50 text-sm font-semibold">
                Save &amp; Add Another
            </button>
            <button type="submit"
                    class="px-5 py-2 rounded-lg border border-cocoa-600 text-cocoa-600 hover:bg-beige-200 text-sm font-semibold">
                Save &amp; View
            </button>
            <a href="{{ route('products.manage') }}" class="px-5 py-2 text-sm font-semibold text-cocoa-700/70 hover:underline">Cancel</a>
        </div>
    </form>
@endsection
