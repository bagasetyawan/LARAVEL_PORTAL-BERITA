<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Comment;

class NewsController extends Controller
{
   public function index() {
        // Tambahkan 'comments' di dalam array with
        return response()->json([
            'data' => News::with(['author', 'comments'])->latest()->get()
        ]);
    }

    public function show($id) {
        // Ambil detail berita + komentar + user yg komen
        $news = News::with(['author', 'comments.user'])->find($id);
        if(!$news) return response()->json(['message'=>'Not found'], 404);
        return response()->json(['data' => $news]);
    }

    public function storeComment(Request $request, $id) {
        $request->validate(['body' => 'required']);
        
        $comment = Comment::create([
            'user_id' => auth()->id(), // ID user dari Token
            'news_id' => $id,
            'body' => $request->body
        ]);

        return response()->json([
            'message' => 'Komentar terkirim',
            'data' => $comment
        ]);
    }
    
    // Fungsi bantuan buat isi berita dummy lewat Postman
    public function createNews(Request $request) {
        $news = News::create([
            'title' => $request->title,
            'content' => $request->content,
            'image_url' => $request->image_url,
            'user_id' => auth()->id()
        ]);
        return response()->json(['message' => 'Berita dibuat', 'data' => $news]);
    }
}