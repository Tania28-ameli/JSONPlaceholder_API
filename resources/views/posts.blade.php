<h1>Posts del usuario {{ $id }}</h1>

<ul>
  @foreach ($posts as $post)
  <li>
    <a href="/posts/{{ $post['id'] }}/comentarios">
      {{ $post['title'] }}
    </a>
  </li>
  @endforeach
</ul>