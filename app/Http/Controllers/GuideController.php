<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index(Request $request)
    {
        $categorySlug = $request->query('kategori');
        $filterError = null;
        if ($categorySlug !== null
            && (! is_string($categorySlug) || ! Category::query()->where('slug', $categorySlug)->exists())) {
            $filterError = 'Kategori yang dipilih tidak ditemukan.';
            $categorySlug = null;
        }

        $categories = Category::query()->orderBy('name')->get();

        $articles = Article::query()
            ->with('category')
            ->when($categorySlug, function ($query, $categorySlug) {
                $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                    $categoryQuery->where('slug', $categorySlug);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('guides.index', compact('articles', 'categories', 'categorySlug', 'filterError'));
    }

    public function show(Article $article)
    {
        $article->load('category');

        return view('guides.show', compact('article'));
    }
}
