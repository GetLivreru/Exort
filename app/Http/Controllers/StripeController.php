<?php

namespace App\Http\Controllers;


use App\Mail\PaymentReceiptMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Customer;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
    }

    // Показать форму оплаты
    public function showPaymentForm()
    {
        return view('payment.form');
    }

    // Создание платежа
    public function createPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:100', // минимум 1 рубль
            'description' => 'nullable|string|max:255',
        ]);

        try {
            $user = auth()->user();

            // Создаем или получаем Stripe Customer
            $customer = Customer::create([
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ]);

            // Создаем Payment Intent
            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount,
                'currency' => 'rub',
                'customer' => $customer->id,
                'description' => $request->description ?? 'Оплата на сайте',
                'metadata' => [
                    'user_id' => $user->id,
                    'order_id' => $request->order_id ?? null,
                ],
            ]);

            // Сохраняем в нашу БД
            $payment = Payment::create([
                'user_id' => $user->id,
                'stripe_payment_intent_id' => $paymentIntent->id,
                'stripe_customer_id' => $customer->id,
                'amount' => $request->amount,
                'currency' => 'rub',
                'description' => $request->description,
                'metadata' => $request->metadata ?? [],
            ]);

            return response()->json([
                'client_secret' => $paymentIntent->client_secret,
                'payment_id' => $payment->id,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Подтверждение платежа
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
        ]);

        try {
            $paymentIntent = PaymentIntent::retrieve($request->payment_intent_id);

            $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();

            if (! $payment) {
                return response()->json(['error' => 'Payment not found'], 404);
            }

            if ($paymentIntent->status === 'succeeded') {
                $payment->update([
                    'status' => 'succeeded',
                    'paid_at' => now(),
                ]);
                Mail::to($payment->user->email)->send(new PaymentReceiptMail($payment, $payment->user));

                return response()->json([
                    'message' => 'Payment successful!',
                    'payment' => $payment,
                ]);
            }
            if ($paymentIntent->status === 'pending') {
                $payment->update([
                    'status' => 'pending',
                    'paid_at' => now(),
                ]);
                Mail::to($payment->user->email)->send(new PaymentReceiptMail($payment, $payment->user));

                return response()->json([
                    'message' => 'Payment pending!',
                    'payment' => $payment,
                ]);
            }

            return response()->json([
                'message' => 'Payment not completed',
                'status' => $paymentIntent->status,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Webhook для получения уведомлений от Stripe
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $webhookSecret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = Webhook::constructEvent($payload, $signature, $webhookSecret);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Обрабатываем различные события
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentFailed($event->data->object);
                break;
        }

        return response()->json(['status' => 'received'], 200);
    }

    private function handlePaymentSucceeded($paymentIntent)
    {
        $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();

        if ($payment) {
            $payment->update([
                'status' => 'succeeded',
                'paid_at' => now(),
            ]);
            Mail::to($payment->user->email)->send(new PaymentReceiptMail($payment, $payment->user));


            // Здесь можно добавить логику:
            // - Отправка email пользователю
            // - Активация подписки
            // - Обновление заказа и т.д.
        }
    }

    private function handlePaymentFailed($paymentIntent)
    {
        $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();

        if ($payment) {
            $payment->update(['status' => 'failed']);
        }
    }
    public function paymentHistory()
    {
        $payments = Payment::where('user_id', auth()->user()->id)->get();
        return view('payment.history', compact('payments'));
    }
}
