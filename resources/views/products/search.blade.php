<div>
    <form action="{{ route('products.search') }}" method="POST">
        @csrf
        <input type="text" name="search">
        <button type="submit">search</button>
        
    </form>
</div>