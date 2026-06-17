@extends('layouts.main')

@section('header-title')
Всі пости
@endsection


@section('content')


<div class="features-section">
    <h2>Пости</h2>
    <div class="features-grid">
        @foreach($posts as $pst)
        <div class="feature-card">
            <h3>{{$pst->title}}</h3>
            <p>{{$pst->anons}}</p>
            <p><a href="{{route('posts.one', $pst->id)}}">Детальніше</a></p>
        </div>
        
       @endforeach

    </div>
</div>

@endsection    

