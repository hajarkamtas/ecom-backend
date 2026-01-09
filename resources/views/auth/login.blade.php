<!DOCTYPE html>
<html>
<body>

<h1>Login</h1>

<form method="POST" action="{{ route('auth.check') }}">
    @csrf

    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password :</label><br>
    <input type="password" name="pass" required><br><br>

    <button type="submit">Login</button>
</form>

@if(isset($msg))
    <p>{{ $msg }}</p>
@endif

</body>
</html>





