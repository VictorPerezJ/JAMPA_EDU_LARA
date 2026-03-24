<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh;">

<div class="card p-4 shadow" style="width:350px;">

<h4 class="mb-3 text-center">JAMPA EDU</h4>

<form method="POST">
@csrf

<input name="username" class="form-control mb-3" placeholder="Usuario">
<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña">

<button class="btn btn-dark w-100">Entrar</button>

@if($errors->any())
<div class="text-danger mt-2">
{{ $errors->first() }}
</div>
@endif

</form>

</div>

</body>
</html>