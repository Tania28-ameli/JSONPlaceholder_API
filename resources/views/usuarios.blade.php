<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

  <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Usuarios</h1>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @forelse($usuarios as $usuario)
    <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <!-- Nombre de usuario -->
      <h2 class="text-xl font-semibold text-blue-600 mb-3">{{ $usuario['name'] }}</h2>
      <p class="text-gray-500 mb-3">{{ $usuario['email'] }}</p>

      <!-- Posts del usuario -->
      <div class="space-y-3">
        @forelse($usuario['posts'] as $post)
        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
          <h3 class="font-medium text-gray-800 mb-1">{{ $post['title'] }}</h3>
          <p class="text-gray-600 text-sm mb-2">{{ $post['body'] }}</p>

          <!-- Comentarios del post -->
          <div class="ml-3 mt-2 space-y-1">
            @forelse($post['comments'] as $comment)
            <div class="bg-white rounded-md p-2 text-sm text-gray-700 border border-gray-100">
              <p class="font-semibold">{{ $comment['name'] }}</p>
              <p>{{ $comment['body'] }}</p>
            </div>
            @empty
            <p class="text-gray-400 text-sm">Sin comentarios</p>
            @endforelse
          </div>
        </div>
        @empty
        <p class="text-gray-400">Sin posts disponibles</p>
        @endforelse
      </div>
    </div>
    @empty
    <p class="col-span-full text-center text-gray-500">No hay usuarios disponibles</p>
    @endforelse
  </div>

</body>

</html>