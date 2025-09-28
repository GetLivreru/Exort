<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .receipt-details { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .detail-row { display: flex; justify-content: space-between; margin: 10px 0; padding: 8px 0; border-bottom: 1px solid #eee; }
        .total { font-size: 24px; font-weight: bold; color: #28a745; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧾 Чек об оплате</h1>
            <p>Спасибо за вашу покупку!</p>
        </div>
        
        <div class="content">
            <h2>Здравствуйте, {{ $user->name }}!</h2>
            <p>Ваш платеж успешно обработан. Ниже детали транзакции:</p>
            
            <div class="receipt-details">
                <div class="detail-row">
                    <span>ID платежа:</span>
                    <strong>{{ $payment->id }}</strong>
                </div>
                <div class="detail-row">
                    <span>Дата и время:</span>
                    <strong>{{ $payment->created_at->format('d.m.Y H:i') }}</strong>
                </div>
                <div class="detail-row">
                    <span>Описание:</span>
                    <strong>{{ $payment->description ?: 'Платеж на сайте' }}</strong>
                </div>
                <div class="detail-row">
                    <span>Stripe ID:</span>
                    <strong>{{ $payment->stripe_payment_intent_id }}</strong>
                </div>
                <div class="detail-row total">
                    <span>Сумма:</span>
                    <strong>{{ $payment->amount / 100 }}₽</strong>
                </div>
            </div>
            
            <p style="color: #28a745;">✅ Статус: Успешно оплачено</p>
        </div>
        
        <div class="footer">
            <p>С уважением, команда Laravel App</p>
            <p><small>Если у вас есть вопросы, свяжитесь с нами</small></p>
        </div>
    </div>
</body>
</html>