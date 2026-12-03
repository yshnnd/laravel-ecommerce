{{-- Shared fields for create & edit. Expects $categories, and optionally $product --}}
@php $product = $product ?? null; @endphp

@if ($errors->any())
    <div class="sm:col-span-2 p-4 rounded-xl bg-[#f6e3e0] border border-[#e3b9b2] text-[#7a2a22] text-sm">
        <p class="font-bold mb-1">Please fix the following:</p>
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label class="block">
    <span class="text-sm font-semibold">Book Title *</span>
    <input type="text" name="name" value="{{ old('name', $product?->name) }}" required
           class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">
</label>

<label class="block">
    <span class="text-sm font-semibold">Author</span>
    <input type="text" name="author" value="{{ old('author', $product?->author) }}"
           class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">
</label>

<label class="block">
    <span class="text-sm font-semibold">Genre / Category *</span>
    <select name="category_id" required class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">
        <option value="">— Choose a genre —</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</label>

<div class="grid grid-cols-2 gap-3">
    <label class="block">
        <span class="text-sm font-semibold">Price (₱) *</span>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" required
               class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">
    </label>
    <label class="block">
        <span class="text-sm font-semibold">Stock *</span>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product?->stock) }}" required
               class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">
    </label>
</div>

<label class="block sm:col-span-2">
    <span class="text-sm font-semibold">Description *</span>
    <textarea name="description" rows="5" required
              class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm">{{ old('description', $product?->description) }}</textarea>
</label>

<div class="sm:col-span-2 grid sm:grid-cols-[auto_1fr] gap-4 items-start">
    <div class="w-28 aspect-[3/4] rounded-lg overflow-hidden border border-beige-200 bg-beige-200 flex items-center justify-center text-xs text-cocoa-700/60">
        <img id="preview"
             src="{{ $product?->image ? asset('storage/' . $product->image) : '' }}"
             class="w-full h-full object-cover {{ $product?->image ? '' : 'hidden' }}" alt="Cover preview">
        <span id="preview-empty" class="{{ $product?->image ? 'hidden' : '' }}">No cover</span>
    </div>
    <label class="block">
        <span class="text-sm font-semibold">
            Book Cover {{ $product ? '(leave empty to keep the current cover)' : '*' }}
        </span>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $product ? '' : 'required' }}
               onchange="previewCover(this)"
               class="mt-1 w-full border border-beige-200 bg-white rounded-lg px-3 py-2 text-sm file:mr-3 file:px-3 file:py-1 file:rounded-md file:border-0 file:bg-beige-200 file:text-cocoa-700 file:font-semibold">
        <span class="text-xs text-cocoa-700/60">JPG, JPEG, PNG or WEBP · max 4 MB</span>
    </label>
</div>

<script>
    function previewCover(input) {
        const file = input.files[0];
        if (!file) return;
        const img = document.getElementById('preview');
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        document.getElementById('preview-empty').classList.add('hidden');
    }
</script>
