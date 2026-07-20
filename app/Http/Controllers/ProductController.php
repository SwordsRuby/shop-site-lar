<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $category_title = $request->category_title;
        $search = $request->search;
        $min_price = $request->min_price;
        $max_price = $request->max_price;
        $categories = Category::withCount('products')->get();

        // Products filter specified by scopes/possible improvement?
        $products = Product::query()
            ->whereCategory($category_title)
            ->search($search)
            ->inPriceRange($min_price, $max_price)
            ->latest()
            ->with('category')
            ->paginate(3);
        $products->all_count = Product::all()->count();
        // $categories->products_count = Category::withCount('products')->get()->sum('products_count');

        return view('index', compact(['products', 'categories']));
    }

    public function indexAdmin(Request $request)
    {
        $categories = Category::all();

        $products = Product::query()
            ->latest()
            ->with('category')
            ->paginate(3);

        return view('products.products', compact(['products', 'categories']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.product-create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:3|max:1000',
            'price' => 'required|numeric|min:0',
            'images' => 'required|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,webp|max:4096',
            'category_id' => 'required|numeric|exists:categories,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $product = new Product();
        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->category_id = $request->category_id;
        // if ($request->hasFile('image')) {
        //     $path = $request->file('image')->store('products', 'public');
        //     $product->image = $path;
        // }

        if ($request->hasFile('images')) {
            $path = $request->file('images')[0]->store('products', 'public');
            $product->image = $path;
        }

        $product->save();


        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image != $request->file('images')[0]) {
                    $path = $image->store('products', 'public');
                    $imageObject = new Image();
                    $imageObject->path = $path;
                    $imageObject->product_id = $product->id;
                    $imageObject->save();
                }
            }
        }


        return redirect()->route('products.index')->with('message', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->with('images')->get();
        return view('products.product-show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.product-edit', compact(['product', 'categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:3|max:1000',
            'price' => 'required|numeric|min:0',
            'images' => 'array|max:5',
            'images.*' => 'image|mimes:jpeg,png,webp|max:4096',
            'category_id' => 'required|numeric|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->category_id = $request->category_id;
        if ($request->hasFile('images')) {
            Storage::disk('public')->delete($product->image);
            $path = $request->file('images')[0]->store('products', 'public');
            $product->image = $path;
        }
        $product->save();

        if ($request->hasFile('images')) {
            $imagesDeletes = Image::where('product_id', '=', $product->id)->get();
            foreach ($imagesDeletes as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }

            foreach ($request->file('images') as $image) {
                if ($image != $request->file('images')[0]) {
                    $path = $image->store('products', 'public');
                    $imageObject = new Image();
                    $imageObject->path = $path;
                    $imageObject->product_id = $product->id;
                    $imageObject->save();
                }
            }
        }

        // if ($request->hasFile('image')) {
        //     Storage::disk('public')->delete($product->image);
        //     $path = $request->file('image')->store('products', 'public');
        //     $product->image = $path;
        // }


        return redirect()->route('products.index')->with('message', 'Product update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Storage::disk('public')->delete($product->image);

        $images = Image::where('product_id', '=', $product->id)->get();
        foreach ($images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();
        return redirect()->route('products.indexAdmin')->with('message', 'Product delete successfully');
    }
}
