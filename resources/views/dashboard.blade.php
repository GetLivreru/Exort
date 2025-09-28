@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>👋 Добро пожаловать, {{ Auth::user()->name }}!</h4>
                <span class="badge bg-success">Авторизован</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>📋 Информация о профиле</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Имя:</strong></td>
                                <td>{{ Auth::user()->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ Auth::user()->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Дата регистрации:</strong></td>
                                <td>{{ Auth::user()->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Последнее обновление:</strong></td>
                                <td>{{ Auth::user()->updated_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>🚀 Быстрые действия</h5>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" type="button">
                                📝 Редактировать профиль
                            </button>
                            <button class="btn btn-outline-info" type="button">
                                🔑 Сменить пароль
                            </button>
                            <button class="btn btn-outline-secondary" type="button">
                                ⚙️ Настройки
                            </button>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row">
                    <div class="col-md-12">
                        <h5>📈 Статистика</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="card-title">🎯</h3>
                                        <p class="card-text">Активность</p>
                                        <h4>100%</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="card-title">📊</h3>
                                        <p class="card-text">Проекты</p>
                                        <h4>0</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="card-title">⭐</h3>
                                        <p class="card-text">Рейтинг</p>
                                        <h4>Новичок</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="card-title">🏆</h3>
                                        <p class="card-text">Достижения</p>
                                        <h4>1</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="alert alert-info">
                        <h6><strong>🎉 Поздравляем!</strong></h6>
                        <p class="mb-0">Вы успешно создали систему авторизации в Laravel! Теперь вы можете:</p>
                        <ul class="mb-0 mt-2">
                            <li>Регистрировать новых пользователей</li>
                            <li>Входить в систему</li>
                            <li>Безопасно хранить пароли (хэширование)</li>
                            <li>Защищать страницы от неавторизованного доступа</li>
                            <li>Использовать middleware для контроля доступа</li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h5>📈 История платежей</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Summa</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Total Payments</th>
                                                    <th>Total Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($payments as $payment)
                                                <tr>
                                                    <td>{{$payment->id}}</td>
                                                    <td>{{$payment->amount}}</td>
                                                    <td>{{$payment->status}}</td>
                                                    <td>{{$payment->created_at}}</td>
                                                    <td>{{$totalPayments}}</td>
                                                    <td>{{$totalAmount}}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection