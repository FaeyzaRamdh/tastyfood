<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        return view('admin.news.index', compact('news'));
    }
    
    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'title'   => 'required',
        'content' => 'required',
        'image'   => 'required|image|mimes:jpeg,png,jpg,webp,gif'
    ]);

    $imagePath = $request->file('image')->store('news', 'public');

    News::create([
        'title'   => $request->title,
        'content' => $request->content,
        'image'   => $imagePath
    ]);

    return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diupload!');
}

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,webp,gif'
        ]);

        $data = [
            'title'   => $request->title,
            'content' => $request->content,
        ];

        if ($request->hasFile('image')) {
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($data);
        return redirect()->route('admin.news.index')->with('success', 'Berita terupdate');
    }

    public function destroy(News $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        } 
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita terhapus');
    }
}