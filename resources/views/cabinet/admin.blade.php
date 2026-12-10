@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Кабінет адміністратора</h1>
        <p>Записів у блозі: <strong>{{ $total }}</strong></p>
        <p>Авторів: <strong>{{ $authors }}</strong></p>
        <a href="{{ route('blog.admin') }}" class="btn btn-primary">Керувати записами</a>
    </div>
@endsection
