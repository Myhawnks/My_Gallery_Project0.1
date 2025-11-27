<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $news = News::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(8)
            ->appends(['search' => $search]);

        return view('pages.news.gallery', compact('news'));
    }

    public function create()
    {
        return view('pages.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('image'), $imageName);
        }

        $news = new News();
        $news->title = $request->title;
        $news->content = $request->content;
        $news->image = $imageName;
        $slug = Str::slug($request->title);
$originalSlug = $slug;
$counter = 1;

while (\App\Models\News::where('slug', $slug)->exists()) {
    $slug = $originalSlug . '-' . $counter++;
}

$news->slug = $slug;

        $news->user_id = auth()->id();
        $news->save();

        return redirect()->route('news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(News $news)
    {
        return view('pages.news.show', compact('news'));
    }

    public function edit(News $news)
    {
        return view('pages.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('image'), $imageName);
            $news->image = $imageName;
        }

        $news->title = $request->title;
        $news->content = $request->content;
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;

        while (\App\Models\News::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $counter++;
}

$news->slug = $slug;

        $news->save();

        return redirect()->route('news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->image && file_exists(public_path('image/' . $news->image))) {
            unlink(public_path('image/' . $news->image));
        }

        $news->delete();

        return redirect()->route('news.index')->with('success', 'Berita berhasil dihapus.');
    }
}