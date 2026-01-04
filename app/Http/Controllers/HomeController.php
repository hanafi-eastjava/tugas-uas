<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestNews = News::where('status', 'publish')->with('category')->latest()->paginate(9);
        $categories = Category::all();
        return view('home', compact('latestNews', 'categories'));
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)->where('status', 'publish')->with(['comments' => function($q) {
            $q->latest();
        }, 'category'])->firstOrFail();
        $relatedNews = News::where('category_id', $news->category_id)->where('id', '!=', $news->id)->where('status', 'publish')->take(4)->get();
        $categories = Category::all();
        return view('news.show', compact('news', 'relatedNews', 'categories'));
    }

    public function category(Category $category)
    {
        $news = $category->news()->where('status', 'publish')->latest()->paginate(10);
        $categories = Category::all();
        return view('news.category', compact('category', 'news', 'categories'));
    }

    public function storeComment(Request $request, $newsId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'comment_text' => 'required|string',
        ]);

        Comment::create([
            'news_id' => $newsId,
            'name' => $request->name,
            'email' => $request->email,
            'comment_text' => $request->comment_text,
        ]);

        return back()->with('success', 'Comment posted successfully.');
    }
}
