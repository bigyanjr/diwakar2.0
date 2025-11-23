@extends('layouts.app')

@section('content')
<h2>Available Quizzes</h2>
<div class="list-group">
    @foreach($quizzes as $quiz)
        <a href="{{ route('quiz.show', $quiz['id']) }}" class="list-group-item list-group-item-action">
            {{ $quiz['title'] }}
        </a>
    @endforeach
</div>
@endsection
