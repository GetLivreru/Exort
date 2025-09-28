<!-- resources/views/payment/form.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Оплата</h4>
                </div>
                <div class="card-body">
                    <form id="payment-form">
                        @csrf
                        <div class="mb-3">
                            <label for="amount" class="form-label">Сумма (в рублях)</label>
                            <input type="number" id="amount" name="amount" class="form-control" min="1" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <input type="text" id="description" name="description" class="form-control">
                        </div>

                        <!-- Stripe Elements будет вставлен здесь -->
                        <div id="card-element" class="form-control mb-3" style="height: 40px; padding: 10px;">
                            <!-- Поле для карты -->
                        </div>
                        
                        <div id="card-errors" role="alert" class="text-danger mb-3"></div>
                        
                        <button type="submit" id="submit-button" class="btn btn-primary w-100">
                            <span id="button-text">Оплатить</span>
                            <span id="loading-spinner" class="d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                Обработка...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
// JavaScript для обработки платежа
const stripe = Stripe('{{ env("STRIPE_PUBLIC_KEY") }}');
const elements = stripe.elements();

// Создаем элемент для карты
const cardElement = elements.create('card');
cardElement.mount('#card-element');

// Обработка ошибок
cardElement.addEventListener('change', function(event) {
    const displayError = document.getElementById('card-errors');
    if (event.error) {
        displayError.textContent = event.error.message;
    } else {
        displayError.textContent = '';
    }
});

// Обработка отправки формы
document.getElementById('payment-form').addEventListener('submit', async function(event) {
    event.preventDefault();
    
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const loadingSpinner = document.getElementById('loading-spinner');
    
    // Показываем loading состояние
    submitButton.disabled = true;
    buttonText.classList.add('d-none');
    loadingSpinner.classList.remove('d-none');

    const amount = document.getElementById('amount').value * 100; // в копейках
    const description = document.getElementById('description').value;

    try {
        // Создаем Payment Intent
        const response = await fetch('/payment/create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                amount: amount,
                description: description
            })
        });

        const data = await response.json();
        
        if (data.error) {
            throw new Error(data.error);
        }

        // Подтверждаем платеж
        const result = await stripe.confirmCardPayment(data.client_secret, {
            payment_method: {
                card: cardElement,
                billing_details: {
                    name: '{{ auth()->user()->name }}',
                    email: '{{ auth()->user()->email }}'
                }
            }
        });

        if (result.error) {
            document.getElementById('card-errors').textContent = result.error.message;
        } else {
            // Платеж успешен!
            window.location.href = '/payment/success?payment_intent=' + result.paymentIntent.id;
        }

    } catch (error) {
        document.getElementById('card-errors').textContent = error.message;
    }

    // Возвращаем кнопку в исходное состояние
    submitButton.disabled = false;
    buttonText.classList.remove('d-none');
    loadingSpinner.classList.add('d-none');
});
</script>
@endsection