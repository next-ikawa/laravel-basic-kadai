<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PostController extends Controller
{
    // 投稿一覧ページ（もし以前の課題で使っていた場合は残しておきます）
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    // 投稿データの作成ページを表示
    public function create()
    {
        return view('posts.create');
    }

    // バリデーションとデータの保存処理
    public function store(Request $request)
    {
        // バリデーションの設定
        $request->validate([
            'title' => 'required|max:20',
            'content' => 'required|max:200',
        ]);

        // フォームの入力値をもとに、postsテーブルにデータを追加
        $post = new Post();
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->save();

        // 投稿一覧ページにリダイレクト
        return redirect('/posts');
    }
    public function show($id)
    {
        $post = Post::find($id);

        return view('posts.show', compact('post'));
    }

    // ★これを一番下に追加（全件CSV出力処理）
    public function export(): StreamedResponse
    {
        $fileName = 'posts_all_' . date('Ymd_His') . '.csv';

        $response = new StreamedResponse(function () {
            $stream = fopen('php://output', 'w');

            // Excelでの文字化け防止（BOM付与）
            fwrite($stream, "\xEF\xBB\xBF");

            // 1行目：見出し
            fputcsv($stream, ['ID', 'タイトル', '本文', '作成日時', '更新日時']);

            // 2行目以降：postsテーブルのデータを全件出力
            Post::chunk(100, function ($posts) use ($stream) {
                foreach ($posts as $post) {
                    fputcsv($stream, [
                        $post->id,
                        $post->title,
                        $post->content,
                        $post->created_at,
                        $post->updated_at,
                    ]);
                }
            });

            fclose($stream);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }
}
