<h1>Usuarios</h1>

<ul>
  @foreach ($users as $user)
  <li>
    <a href="/usuarios/{{ $user['id'] }}/posts">
      {{ $user['name'] }}
    </a>
  </li>
  @endforeach
</ul>