<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Script;
use App\Models\Qa;

class CallController extends Controller
{
    // アポインター用：閲覧画面
    public function index()
    {
        $scripts = Script::orderBy('order')->get();
        $qas = Qa::all();

        return view('call.index', compact('scripts', 'qas'));
    }

    // 管理者用：登録・一覧画面
    public function admin()
    {
        $scripts = Script::orderBy('order')->get();
        $qas = Qa::all();

        return view('call.admin', compact('scripts', 'qas'));
    }

    // スクリプトの保存
    public function storeScript(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        Script::create([
            'title' => $request->title,
            'content' => $request->content,
            'order' => $request->order ?? 0,
        ]);

        return redirect('/admin')->with('success', 'スクリプトを登録しました！');
    }

    // スクリプトの削除
    public function destroyScript($id)
    {
        Script::findOrFail($id)->delete();
        return redirect('/admin')->with('success', 'スクリプトを削除しました。');
    }

    // Q&Aの保存
    public function storeQa(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
        ]);

        Qa::create([
            'category' => $request->category,
            'question' => $request->question,
            'answer' => $request->answer,
        ]);

        return redirect('/admin')->with('success', 'Q&Aを登録しました！');
    }

    // Q&Aの削除
    public function destroyQa($id)
    {
        Qa::findOrFail($id)->delete();
        return redirect('/admin')->with('success', 'Q&Aを削除しました。');
    }
}
