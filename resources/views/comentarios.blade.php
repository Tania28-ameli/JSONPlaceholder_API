<h1>Comentarios del post {{ $id }}</h1>

<ul>
  @foreach ($comments as $comment)
  <li>
    <strong>{{ $comment['email'] }}</strong>: {{ $comment['body'] }}
  </li>
  @endforeach
</ul>