@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="error-page py-5">
                <div class="mb-4">
                    <h1 class="display-1 text-danger fw-bold">500</h1>
                </div>
                <div class="mb-4">
                    <h2 class="h4 text-dark">Внутренняя ошибка сервера</h2>
                    <p class="text-muted">Что-то пошло не так на нашей стороне. Мы уже работаем над исправлением!</p>
                </div>
                <div class="mb-4">
                    <svg width="200" height="150" viewBox="0 0 200 150" class="text-danger">
                        <circle cx="100" cy="75" r="60" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M70 60 L130 90 M130 60 L70 90" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        <path d="M85 110 Q100 125 115 110" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-home me-2"></i>На главную
                    </a>
                    <a href="javascript:location.reload()" class="btn btn-outline-warning btn-lg">
                        <i class="fas fa-refresh me-2"></i>Обновить
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
