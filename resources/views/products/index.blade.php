
Hello, you are {{ $email }}, your privilege is {{ $priv }}
<br><br>

<a href="{{ route('auth.logout') }}">Logout</a><br>


<br><br>

@include('products.search')

<table border="1" cellpadding="5">
<tr>
    <th>Name</th>
    <th>Description</th>
    <th>Production Date</th>
    <th>Type</th>
    <th>Price</th>
    <th>Picture</th>
    <th>Category</th>
    <th>Show</th>
    @if($priv=='A') <th>Delete</th><th>Edit</th> @endif
    @if($priv=='U') <th>Add</th> @endif
    <th>Pdf</th>
</tr>

@foreach($prods as $prod)
<tr>
    <td>{{ $prod->name }}</td>
    <td>{{ $prod->description }}</td>
    <td>{{ $prod->pdDate }}</td>
    <td>{{ $prod->type=='W'?'Weight':'Unit' }}</td>
    <td>{{ $prod->price }}</td>
    <td><img src="{{ asset('pictures/'.$prod->picture) }}" width="80"></td>
    <td>{{ $prod->category->name }}</td>

    <td>
        <a href="{{ route('product.show',['id'=>$prod->id]) }}">
            Show
        </a>
    </td>

    @if($priv=='A')
    <td>
        <a href="{{ route('product.del',['id'=>$prod->id]) }}">
        <img src="{{ asset('icons/delete.png') }}" style="height:35px; width:auto;">
        </a>
    </td>
    <td>
        <a href="{{ route('product.edit',['id'=>$prod->id]) }}">
        <img src="{{ asset('icons/edit.png') }}" style="height:35px; width:auto;">
        </a>
    </td>
    @endif

    @if($priv=='U')
    <td>
        <form action="{{ route('products.add2cart',['id'=>$prod->id]) }}" method="POST">
            @csrf
            <input type="number" name="quantity" min="1" value="1">
            <input type="submit" value="Add">
        </form>
    </td>
    @endif
    <td>
    <a href="{{ route('product.pdf', ['id'=>$prod->id]) }}">
        <img src="{{ asset('icons/pdf.jpeg') }}" width="20">
    </a>
</td>

</tr>
@endforeach
</table>
<br><br>
@if ($priv=='U')
<a href="{{ route('product.cart') }}"><img src="{{ asset('icons/cart.png') }}" width="40"></a>
@endif

@if($priv=='A')
<br><a href="{{ route('products.form') }}"><img src="{{ asset('icons/add.png') }}" width="40"></a>
@endif
