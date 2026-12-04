@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Кабінет автора</h1>
        <p>Ваші записи: <strong>{{ $own->count() }}</strong></p>

        @forelse ($own as $blog)
            <p>
                <a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a>
            </p>
        @empty
            <p>Ви ще не створили жодного запису.</p>
        @endforelse
    </div>
@endsection
