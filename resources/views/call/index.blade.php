<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>テレアポ トークスクリプト＆Q&A</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Meiryo", "Hiragino Kaku Gothic ProN", sans-serif; background-color: #f3f4f6; color: #1f2937; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        /* ヘッダー */
        header { background-color: #1e293b; color: #ffffff; padding: 10px 16px; display: flex; align-items: center; gap: 16px; flex-shrink: 0; }
        header h1 { font-size: 15px; white-space: nowrap; }
        .search-box-wrapper { flex: 1; }
        #qaSearch { width: 100%; padding: 8px 12px; font-size: 14px; border: 2px solid #60a5fa; border-radius: 6px; background-color: #ffffff; color: #111827; outline: none; }

        /* パターン切り替えタブ */
        .tab-bar { background-color: #334155; padding: 8px 16px 0; display: flex; gap: 6px; flex-shrink: 0; }
        .tab-btn { background-color: #475569; color: #e2e8f0; border: none; padding: 8px 14px; border-radius: 6px 6px 0 0; font-size: 13px; font-weight: bold; cursor: pointer; }
        .tab-btn.active { background-color: #ffffff; color: #1e40af; }

        /* メイン2カラム */
        main { flex: 1; display: flex; overflow: hidden; }
        section { width: 50%; overflow-y: auto; padding: 16px; }
        .left-pane { background-color: #ffffff; border-right: 1px solid #d1d5db; }
        .right-pane { background-color: #f9fafb; }
        h2 { font-size: 15px; color: #334155; padding-bottom: 6px; margin-bottom: 14px; border-bottom: 2px solid #3b82f6; }
        .right-pane h2 { border-bottom-color: #10b981; }

        /* スクリプトカード */
        .script-card { background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 14px; margin-bottom: 14px; }
        .script-title { font-weight: bold; color: #1e40af; font-size: 14px; margin-bottom: 6px; }
        .badge-num { background-color: #2563eb; color: #ffffff; font-size: 11px; padding: 2px 7px; border-radius: 4px; margin-right: 6px; }
        .script-content { font-size: 13.5px; line-height: 1.65; white-space: pre-wrap; }

        /* Q&Aカード */
        .qa-item { background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .qa-category { display: inline-block; background-color: #d1fae5; color: #065f46; font-size: 11px; font-weight: bold; padding: 2px 7px; border-radius: 4px; margin-bottom: 4px; }
        .qa-question { font-weight: bold; color: #dc2626; font-size: 13.5px; margin-bottom: 6px; }
        .qa-answer { background-color: #f9fafb; border-left: 4px solid #10b981; padding: 8px 10px; font-size: 13px; line-height: 1.6; white-space: pre-wrap; }
    </style>
</head>
<body>

    <header>
        <h1>📞 UTMテレアポ</h1>
        <div class="search-box-wrapper">
            <input type="text" id="qaSearch" placeholder="🔍 キーワード検索（例：折り返し、薬局、NG、再コール、忙しい...）">
        </div>
    </header>

    <!-- 4パターンの切り替えタブ -->
    <div class="tab-bar">
        @php
            $types = $scripts->pluck('type')->unique();
        @endphp
        @foreach($types as $type)
            <button class="tab-btn {{ $loop->first ? 'active' : '' }}" onclick="switchTab('{{ $type }}', this)">
                {{ $type }}
            </button>
        @endforeach
    </div>

    <main>
        <!-- 左：トークスクリプト -->
        <section class="left-pane">
            <h2>📋 トークスクリプト</h2>
            @foreach($scripts as $script)
                <div class="script-card" data-type="{{ $script->type }}" style="{{ $script->type === $types->first() ? '' : 'display:none;' }}">
                    <div class="script-title">
                        <span class="badge-num">{{ $script->order }}</span>
                        {{ $script->title }}
                    </div>
                    <div class="script-content">{{ $script->content }}</div>
                </div>
            @endforeach
        </section>

        <!-- 右：質疑応答・ルール一覧 -->
        <section class="right-pane">
            <h2>💡 切り返し・注意事項一覧</h2>
            <div id="qaList">
                @foreach($qas as $qa)
                    <div class="qa-item">
                        @if($qa->category)
                            <span class="qa-category">{{ $qa->category }}</span>
                        @endif
                        <div class="qa-question">{{ $qa->question }}</div>
                        <div class="qa-answer">{{ $qa->answer }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <script>
        // タブ切り替え処理
        function switchTab(type, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.script-card').forEach(card => {
                card.style.display = (card.dataset.type === type) ? '' : 'none';
            });
        }

        // Q&Aリアルタイム検索
        document.getElementById('qaSearch').addEventListener('input', function(e) {
            const keyword = e.target.value.toLowerCase();
            document.querySelectorAll('.qa-item').forEach(item => {
                item.style.display = item.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>

</body>
</html>
