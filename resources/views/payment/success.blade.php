@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5 text-center">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <div class="bg-success bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-check text-white" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>

                    <!-- Success Message -->
                    <h2 class="text-success fw-bold mb-3">Платеж успешен!</h2>
                    <p class="text-muted mb-4">Ваша транзакция была обработана успешно. Спасибо за доверие!</p>

                    <!-- Payment Details -->
                    <div class="bg-light rounded-3 p-4 mb-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">ID транзакции:</span>
                                    <code class="bg-white px-2 py-1 rounded small">{{ request('payment_intent') }}</code>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Дата:</span>
                                    <span class="fw-medium">{{ now()->format('d.m.Y H:i') }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Статус:</span>
                                    <span class="badge bg-success rounded-pill">Оплачено</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg rounded-3">
                            <i class="fas fa-home me-2"></i>На главную
                        </a>
                        <a href="{{ route('payment.form') }}" class="btn btn-outline-secondary rounded-3">
                            <i class="fas fa-plus me-2"></i>Новый платеж
                        </a>
                    </div>

                    <!-- Additional Info -->
                    <div class="mt-4 pt-3 border-top">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Ваши данные защищены SSL шифрованием
                        </small>
                    </div>
                </div>
            </div>

            <!-- Floating Animation -->
            <style>
                .card {
                    animation: float 3s ease-in-out infinite;
                }
                
                @keyframes float {
                    0%, 100% { transform: translateY(0px); }
                    50% { transform: translateY(-10px); }
                }
                
                .bg-success.bg-gradient {
                    background: linear-gradient(45deg, #198754, #20c997) !important;
                }
            </style>
        </div>
    </div>
</div>

<!-- Font Awesome для иконок -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection