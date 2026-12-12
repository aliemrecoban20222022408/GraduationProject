<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Message;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->with('category')->orderBy('id')->get();

        $bestSellers = Product::query()
            ->with('category')
            ->inRandomOrder()
            ->limit(10)
            ->get();

        $computersAndPhones = Product::query()
            ->with('category')
            ->whereHas('category', function ($query): void {
                $query->whereIn('title', [
                    'Desktop Computer',
                    'Laptop Computer',
                    'Smart Phone',
                ]);
            })
            ->orderBy('id')
            ->get();

        return view('home.homepage', [
            'products' => $products,
            'bestSellers' => $bestSellers,
            'computersAndPhones' => $computersAndPhones,
        ]);
    }

    public function aboutUs(): View
    {
        return view('home.aboutus', [
            'setting' => Setting::query()->first(),
        ]);
    }

    public function references(): View
    {
        return view('home.references', [
            'setting' => Setting::query()->first(),
        ]);
    }

    public function contact(): View
    {
        return view('home.contact', [
            'setting' => Setting::query()->first(),
        ]);
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Message::query()->create([
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'New',
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Your message has been sent to the admin.');
    }

    public function search(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $query = Product::query()
            ->with('category')
            ->where('title', 'like', '%'.$validated['q'].'%');

        if (! empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        $products = $query->orderBy('id')->get();

        return view('home.search', [
            'products' => $products,
            'query' => $validated['q'],
        ]);
    }

    public function category(Category $category): View
    {
        $products = Product::query()
            ->where('category_id', $category->id)
            ->with('category')
            ->orderBy('id')
            ->get();

        return view('home.category', [
            'category' => $category,
            'products' => $products,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        $categories = Category::query()->orderBy('title')->get();
        $comments = $product->comments()
            ->with('user')
            ->latest()
            ->get();

        return view('home.product', [
            'product' => $product,
            'categories' => $categories,
            'comments' => $comments,
        ]);
    }

    public function storeComment(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'review' => ['required', 'string', 'max:255'],
            'rate' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Comment::query()->create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'subject' => $validated['subject'],
            'review' => $validated['review'],
            'IP' => $request->ip(),
            'rate' => $validated['rate'],
            'status' => 'New',
        ]);

        return redirect()
            ->route('product.show', $product)
            ->with('success', 'Your comment has been added.');
    }
}
