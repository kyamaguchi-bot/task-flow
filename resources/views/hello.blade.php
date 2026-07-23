<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Hello</title>
</head>
<body>

<h1>こんにちは まる さん！</h1>

<p>Laravelへようこそ！🎉</p>

<hr />

<h2>■DB一覧</h2>

@foreach ($tasks as $task)

<p>{{ $task->title }}</p>

@endforeach


</body>
</html>