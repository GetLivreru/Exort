@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="error-page py-5">
                <div class="mb-4">
                    <h1 class="display-1 text-primary fw-bold">404</h1>
                </div>
                <div class="mb-4">
                    <h2 class="h4 text-dark">Упс! Страница не найдена</h2>
                    <p class="text-muted">Страница, которую вы ищете, не существует или была перемещена.</p>
                </div>
                <div class="mb-4">
                    <svg width="200" height="150" viewBox="0 0 200 150" class="text-muted">
                        <circle cx="100" cy="75" r="60" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M70 60 L130 60 M70 90 L130 90" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        <circle cx="85" cy="60" r="3" fill="currentColor"/>
                        <circle cx="115" cy="60" r="3" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-home me-2"></i>На главную
                    </a>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Назад
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
