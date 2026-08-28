<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario -Rua 13</title>
</head>
<body>
    
    <div class="editar-usuario">
        <h1>Editar Usuário</h1>

        <form method="POST" action="{{ route('usuarios.update', $user->id) }}">
            @csrf
            @method('PUT')

        </form>


    </div>
</body>
</html>