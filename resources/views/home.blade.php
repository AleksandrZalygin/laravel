@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div style="text-align: center; padding: 40px 0;">
        <h2 style="font-size: 36px; color: #333; margin-bottom: 20px;">Добро пожаловать!</h2>
        <p style="font-size: 18px; color: #666; margin-bottom: 30px;">
            Laravel
        </p>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="{{ route('form.show') }}" style="display: inline-block; padding: 12px 30px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">
                Заполнить форму
            </a>
            <a href="{{ route('data.index') }}" style="display: inline-block; padding: 12px 30px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">
                Просмотр данных
            </a>
        </div>
    </div>
@endsection
