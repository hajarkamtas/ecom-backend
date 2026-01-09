<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product PDF</title>
</head>
<body>

<h2>Product Information</h2>

<p><b>Name:</b> {{ $prod->name }}</p>
<p><b>Description:</b> {{ $prod->description }}</p>
<p><b>Date:</b> {{ $prod->pdDate }}</p>
<p><b>Type:</b> {{ $prod->type }}</p>
<p><b>Price:</b> {{ $prod->price }}</p>
<p><b>Category:</b> {{ $prod->category->name }}</p>

</body>
</html>
