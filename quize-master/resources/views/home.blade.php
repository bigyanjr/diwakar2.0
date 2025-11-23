@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 class="display-4">Welcome to Quiz Master</h1>
    <p class="lead">Test your knowledge and compete with others!</p>
    <img src="https://images.unsplash.com/photo-1581092795364-cfe3d3a8f7a7?fit=crop&w=800&q=80" class="img-fluid rounded" alt="Quiz Image">
    <br><br>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get Started</a>
    @else
        <a href="{{ route('quiz.index') }}" class="btn btn-success btn-lg">Take a Quiz</a>
    @endguest
</div>
@endsection
