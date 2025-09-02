@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="alert alert-success text-center">
                <h2>✅ Платеж успешно выполнен!</h2>
                <p>Спасибо за оплату! Ваш платеж обработан.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Вернуться на главную</a>
            </div>
        </div>
    </div>
</div>
@endsection