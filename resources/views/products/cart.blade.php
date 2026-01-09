<!DOCTYPE html>
<html>
<body>

<h2>Your Cart</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    @foreach ($items as $item)
    <tr>
        <td>{{ $item['product']->name }}</td>
        <td>{{ $item['product']->price }}</td>
        <td>{{ $item['qty'] }}</td>
        <td>{{ $item['lineTotal'] }}</td>
        <td>
            <a href="{{ route('cart.remove', ['id' => $item['product']->id]) }}">remove from cart</a>
        </td>
    </tr>
    @endforeach

    <tr>
        <td colspan="3"><b>Total</b></td>
        <td colspan="2"><b>{{ $total }}</b></td>
    </tr>
</table>
<br>
<a href="{{ route('cart.clear') }}">Clear Cart</a>
<br><br>
<a href="{{ route('products.index') }}">Back</a>
<br>
<form action="{{ route('order.validate') }}" method="POST">
    @csrf
    <button type="submit">Validate Order</button>
</form>

</body>
</html>
