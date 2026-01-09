<!DOCTYPE html>
<html>
<body>

<h2>Order Information</h2>

<form method="POST" action="{{ route('order.confirm') }}">
    @csrf

    <label>Name</label><br>
    <input type="text" name="name"><br><br>

    <label>Email</label><br>
    <input type="email" name="email"><br><br>

    <label>Card Number</label><br>
    <input type="text" name="card"><br><br>

    <input type="submit" value="Pay">
</form>

<br>
<a href="{{ route('product.cart') }}">Back to Cart</a>

</body>
</html>
