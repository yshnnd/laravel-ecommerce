<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * READ — Storefront catalog (grid + search + category filter + sort + pagination)
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category_id', $category);
        }

        match ($request->input('sort')) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'title'      => $query->orderBy('name'),
            default      => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * READ — Admin table (manage books + dashboard summary)
     */
    public function manage(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(15)->withQueryString();

        $stats = [
            'total'      => Product::count(),
            'withImages' => Product::whereNotNull('image')->count(),
            'categories' => Category::count(),
            'outOfStock' => Product::where('stock', 0)->count(),
        ];

        return view('products.manage', compact('products', 'stats'));
    }

    /**
     * CREATE — Show the "Add New Book" form
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * CREATE — Validate, upload the cover image, save to database
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(imageRequired: true));

        // Saves to storage/app/public/products and returns "products/filename.jpg"
        $data['image'] = $request->file('image')->store('products', 'public');

        $product = Product::create($data);

        // "Save & Add Another" button keeps you on the form (faster for 100 uploads)
        if ($request->has('add_another')) {
            return redirect()->route('products.create')
                ->with('success', "\"{$product->name}\" uploaded! Add the next book.");
        }

        return redirect()->route('products.show', $product)
            ->with('success', 'Book uploaded successfully!');
    }

    /**
     * READ — Product detail page
     */
    public function show(Product $product)
    {
        $product->load('category');

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }

    /**
     * UPDATE — Show the pre-filled edit form
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * UPDATE — Save changes; replace the image only if a new one was chosen
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(imageRequired: false));

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']); // keep the old image
        }

        $product->update($data);

        return redirect()->route('products.show', $product)
            ->with('success', 'Book updated successfully!');
    }

    /**
     * DELETE — Remove the record and its image file
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.manage')
            ->with('success', 'Product deleted successfully');
    }

    /**
     * Shared validation rules for store() and update()
     */
    private function rules(bool $imageRequired): array
    {
        return [
            'name'        => 'required|string|max:255',
            'author'      => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'required|string',
            'image'       => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }
}
