<div>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>Name :</label>
        <input type="text" name="name">
        <br><br>

        <label>Description :</label>
        <textarea name="description"></textarea>

        <br><br>

        <label>Production Date :</label>
        <input type="date" name="pdDate">

        <br><br>

        <label>Type :</label>
        <input type="radio" name="type" value="U"> U
        <input type="radio" name="type" value="W"> W
        <br><br>

        <label>Picture :</label>
        <input type="file" name="picture">


        <br><br>
        <label>Category :</label>
        <select name="catID">
        <option value="">choose here</option>
        @foreach($cats as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
        </select>
        <label>Price :</label>
        <input type="number" name="price" step="0.01" required>
        <br><br>


        <button type="submit">Add Product</button>
    </form>
</div>
