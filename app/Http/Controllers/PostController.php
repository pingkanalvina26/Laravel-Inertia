<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PostController extends Controller
{
    /**
     * Mengambil post terbaru dan mengirimkannya ke halaman daftar post.
     */
    public function index()
    {
        $posts = Post::latest()->get();
        return Inertia::render('Post/Index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Menampilkan formulir untuk membuat post baru.
     */
    public function create()
    {
        return Inertia::render('Post/Create');
    }

    /**
     * Memvalidasi input, menyimpan post baru, lalu kembali ke daftar post.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        $post = Post::create([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        if ($post) {
            return Redirect::route('posts.index')
                ->with('message', 'Data Berhasil Disimpan!');
        }
    }

    /**
     * Mencari post berdasarkan ID dan menampilkan formulir edit.
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    /**
     * Memvalidasi perubahan, memperbarui post, lalu kembali ke daftar.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return Redirect::route('posts.index')
            ->with('message', 'Data Berhasil Diupdate!');
    }

    /**
     * Menghapus post berdasarkan ID dan kembali ke daftar post.
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return Redirect::route('posts.index')
            ->with('message', 'Data Berhasil Dihapus!');
    }
}