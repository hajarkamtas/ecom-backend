<<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Email</title>
</head>
<body>

    <h2>{{ $data['title'] }}</h2>

    <p>{{ $data['body'] }}</p>

    <br>
    <p>Thanks,<br>{{ config('app.name') }}</p>

</body>
</html>