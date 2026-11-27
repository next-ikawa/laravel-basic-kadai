<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理者用：トーク＆質疑応答登録</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Meiryo", sans-serif; background-color: #f3f4f6; color: #1f2937; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: #1e293b; color: #fff; padding: 15px 20px; border-radius: 8px; }
        header a { color: #93c5fd; text-decoration: none; font-weight: bold; font-size: 14px; }
        .alert { background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; }
        .grid { display: flex; gap: 20px; align-items: flex-start; }
        .box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); width: 50%; }
        h2 { font-size: 18px; border-bottom: 2px solid #3b82f6; padding-bottom: 8px; margin-bottom: 16px; }
        .qa-box h2 { border-bottom-color: #10b981; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 14px; }
        textarea { height: 100px; resize: vertical; }
        button.btn-submit { background-color: #2563eb; color: #fff; border: none; padding: 10px 16px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; }
        .qa-box button.btn-submit { background-color: #059669; }
        .list-area { margin-top: 24px; border-top: 1px solid #e5e7eb; padding-top: 16px; }
        .item-card { background: #f9fafb; border: 1px solid #e5e7eb; padding: 12px; border-radius: 6px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
        .btn-del { background: #ef4444; color: #fff; border: none; padding: 4px 8px; border-radius: 4px; font-size: 12px; cursor: pointer; white-space: nowrap; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>⚙️ トーク＆質疑応答 登録・管理画面</h1>
        <a href="/call" target="_blank">📞 アポインター画面を確認する ↗</a>
    </header>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="grid">
        <!-- 左：トークスクリプト登録 -->
        <div class="box">
            <h2>📋 トークスクリプトを追加</h2>
            <form action="/admin/script" method="POST">
                @csrf
                <div class="form-group">
                    <label>表示順（数字が小さい順に並びます）</label>
                    <input type="number" name="order" value="1" required>
                </div>
                <div class="form-group">
                    <label>段階・タイトル（例：受付突破、担当者トーク）</label>
                    <input type="text" name="title" placeholder="例：1. 受付突破トーク" required>
                </div>
                <div class="form-group">
                    <label>トーク内容</label>
                    <textarea name="content" placeholder="お忙しいところ恐れ入ります。〇〇株式会社の..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">スクリプトを登録する</button>
            </form>

            <!-- 登録済み一覧 -->
            <div class="list-area">
                <h3 style="font-size: 14px; margin-bottom: 10px;">登録済みスクリプト（{{ $scripts->count() }}件）</h3>
                @foreach($scripts as $script)
                    <div class="item-card">
                        <div>
                            <div style="font-weight: bold; font-size: 14px;">[順:{{ $script->order }}] {{ $script->title }}</div>
                            <div style="font-size: 12px; color: #4b5563; margin-top: 4px; white-space: pre-wrap;">{{ $script->content }}</div>
                        </div>
                        <form action="/admin/script/{{ $script->id }}" method="POST" onsubmit="return confirm('削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-del">削除</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 右：Q&A登録 -->
        <div class="box qa-box">
            <h2>💡 質疑応答・切り返しを追加</h2>
            <form action="/admin/qa" method="POST">
                @csrf
                <div class="form-group">
                    <label>カテゴリ（任意：料金、断り文句、他社比較など）</label>
                    <input type="text" name="category" placeholder="例：断り文句">
                </div>
                <div class="form-group">
                    <label>相手からの質問・反論</label>
                    <input type="text" name="question" placeholder="例：今は忙しいから結構です" required>
                </div>
                <div class="form-group">
                    <label>切り返しトーク（回答）</label>
                    <textarea name="answer" placeholder="左様でございますか！お忙しいところ申し訳ございません。1分だけ..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">Q&Aを登録する</button>
            </form>

            <!-- 登録済み一覧 -->
            <div class="list-area">
                <h3 style="font-size: 14px; margin-bottom: 10px;">登録済みQ&A（{{ $qas->count() }}件）</h3>
                @foreach($qas as $qa)
                    <div class="item-card">
                        <div>
                            <div style="font-weight: bold; font-size: 14px; color: #dc2626;">Q. {{ $qa->question }}</div>
                            <div style="font-size: 12px; color: #374151; margin-top: 4px; white-space: pre-wrap;">A. {{ $qa->answer }}</div>
                        </div>
                        <form action="/admin/qa/{{ $qa->id }}" method="POST" onsubmit="return confirm('削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-del">削除</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

</body>
</html>
