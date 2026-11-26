<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>投稿一覧</title>
</head>

<body>
    <h1>投稿一覧</h1>

    <a href="{{ route('posts.create') }}">投稿作成に戻る</a>
    <form action="{{ route('posts.export') }}" method="POST">
    @csrf
    <button type="submit">全件CSV出力</button>
</form>

    <table>
        <tr>
            <th>タイトル</th>
            <th>本文</th>
        </tr>
        @foreach ($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->content }}</td>
            </tr>
        @endforeach
    </table>
</body>

</html>

