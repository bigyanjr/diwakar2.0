@extends('layouts.app')

@section('content')
<h2>Quiz #{{ $id }}</h2>
<form action="{{ route('quiz.submit', $id) }}" method="POST">
    @csrf
    @foreach($questions as $index => $q)
        <div class="mb-3">
            <label><strong>{{ $q['question'] }}</strong></label>
            @foreach($q['options'] as $option)
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="answers[{{ $index }}][user]" value="{{ $option }}" required>
                    <label class="form-check-label">{{ $option }}</label>
                    <input type="hidden" name="answers[{{ $index }}][correct]" value="{{ $q['answer'] }}">
                </div>
            @endforeach
        </div>
    @endforeach
    <button class="btn btn-success">Submit Quiz</button>
</form>
@endsection
