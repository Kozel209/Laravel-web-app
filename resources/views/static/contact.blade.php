@extends('layouts.main')

@section('header-title')
Контакти
@endsection


@section('content')
@if($errors->any())
    <div class="block-error">
        <ul>
            @foreach($errors->all() as $err)
                <li>{{$err}}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="contact-section">
    <div class="contact-card">
        <h1>Зв'яжіться з нами ✉️</h1>
        <p>Маєте запитання чи пропозиції? Заповніть форму нижче, і ми відповімо вам якнайшвидше.</p>

        <form action="{{route('contact.post')}}" method="POST" class="contact-form">
            @csrf
            <div class="form-group">
                <label for="name">Ваше ім'я</label>
                <input type="text" id="name" name="name" value="{{old('name')}}" placeholder="Введіть ваше ім'я" >
            </div>

            <div class="form-group">
                <label for="email">Електронна пошта</label>
                <input type="email" id="email" name="email" value="{{old('email')}}" placeholder="example@mail.com">
            </div>

            <div class="form-group">
                <label for="message">Повідомлення</label>
                <textarea id="message" name="message" rows="5" placeholder="Напишіть ваше повідомлення тут...">{{old('message')}}</textarea>
            </div>

            <button type="submit" class="btn-primary btn-submit">Відправити повідомлення</button>
        </form>
    </div>
</div>


@endsection    

