<div>
    <form action="{{ route('product.update', ['id' => $prod->id]) }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $prod->id }}">

        <label>Name :</label>
        <input type="text" name="name" value="{{ $prod->name }}">
        <br><br>

        <label>Description :</label>
        <textarea name="description">{{ $prod->description }}</textarea>
        <br><br>

        <label>Production Date :</label>
        <input type="date" name="pdDate" value="{{ $prod->pdDate }}">
        <br><br>

        <label>Type :</label>
        @if ($prod->type == 'U')
            <input type="radio" name="type" value="U" checked> U
            <input type="radio" name="type" value="W"> W
        @else
            <input type="radio" name="type" value="U"> U
            <input type="radio" name="type" value="W" checked> W
        @endif
        <br><br>

        <label>Category :</label>
        <select name="catID" required>
            <option value="">Choose here</option>
            @foreach ($cats as $cat)
            <option value="{{ $cat->id }}" @if ($prod->CatID == $cat->id) selected @endif>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>

        <br><br>

        <label>Picture :</label>
        <input type="text" name="picture" value="{{ $prod->picture }}">
        <br><br>

        <button type="submit">Update Product</button>
        <label>Price :</label>
        <input type="number" name="price" step="0.01" value="{{ $prod->price }}">
        <br><br>

    </form>

</div>
