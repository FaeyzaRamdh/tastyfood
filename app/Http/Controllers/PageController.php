<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Gallery;

class PageController extends Controller
{
    public function home()
    {
        $news = News::latest()->take(5)->get();
        $galleries = Gallery::latest()->take(6)->get();

        return view('pages.home', compact('news', 'galleries'));
    }

    public function news()
    {
        $latest = News::latest()->first();

        $otherNews = News::when($latest, function ($query) use ($latest) {
            return $query->where('id', '!=', $latest->id);
        })->latest()->paginate(8);

        return view('pages.news', compact('latest', 'otherNews'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->paginate(8);
        
        return view('pages.gallery', compact('galleries'));
    }

    public function about() 
    { 
        return view('pages.about'); 
    }

    public function contact() 
    { 
        return view('pages.contact'); 
    }

    public function newsDetail(News $news)
    {
        return view('pages.news-detail', compact('news'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        return redirect()->route('contact')->with('success', 'Pesan Anda berhasil terkirim!');
    }
}