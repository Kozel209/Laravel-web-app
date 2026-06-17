@extends('layouts.main')

@section('header-title')
{{$post -> title}}
@endsection


@section('content')

<div class="features-section">
    <h2>Пости</h2>
    <div class="features-grid">
        <div class="feature-card">
            <h3>{{$post->title}}</h3>
            <p>{{$post->text}}</p>
        
        </div>
        
    </div>
</div>

@endsection    
