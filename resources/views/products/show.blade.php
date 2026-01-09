<div>
    <label for="n">Name :</label>
    <p id="a">{{ $prod->name }}</p>

    <label for="d">Description :</label>
    <p id="b">{{ $prod->description }}</p>

    <label for="pr">Production Date :</label>
    <p id="c">{{ $prod->pdDate }}</p>

    <label for="t">Type :</label>
    <p id="d">{{ $prod->type }}</p>

    <label for="pi">Picture :</label>
    <img src="{{ asset('pictures/' . $prod->URL) }}" width="200">

    <br>

    <a href="{{ route('products.index') }}">return</a>
</div>
