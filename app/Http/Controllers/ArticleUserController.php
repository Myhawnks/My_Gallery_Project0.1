<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleUserController extends Controller
{
    // Tampilkan gallery user
    public function user(Request $request)
    {
        $search = $request->input('search');

        $articles = Article::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(8)
            ->appends(['search' => $search]);

        return view('pages.articles.gallery_user', compact('articles'));
    }

    // Form upload foto (create)
    public function create()
    {
        return view('pages.articles.create');
    }

    // Simpan postingan baru
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('image'), $imageName);
        }

        Article::create([
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $imageName,
            'slug'    => \Str::slug($request->title),
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pages.articles.gallery_user')->with('success', 'Postingan berhasil ditambahkan.');
    }

    // Detail artikel
    public function show(Article $article)
    {
        return view('pages.articles.show', compact('gallery'));
    }

    // Edit postingan (hanya milik user sendiri)
    public function edit(Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403, 'Tidak boleh mengedit postingan orang lain.');
        }

        return view('pages.articles.edit', compact('article'));
    }
}
