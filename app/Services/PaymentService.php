<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentService
{
    public function processPayment(Order $order, string $method, array $data = []): array
    {
        return match ($method) {
            'esewa' => $this->simulateEsewaPayment($order, $data),
            'khalti' => $this->simulateKhaltiPayment($order, $data),
            'cash' => $this->processCashPayment($order),
            'card' => $this->processCardPayment($order, $data),
            default => ['success' => false, 'message' => 'Invalid payment method'],
        };
    }

    public function generateTransactionId(string $method): string
    {
        $prefix = match ($method) {
            'esewa' => 'ESW',
            'khalti' => 'KHL',
            'card' => 'CRD',
            default => 'TXN',
        };

        return $prefix . '-' . strtoupper(Str::random(8));
    }

    public function simulateEsewaPayment(Order $order, array $data): array
    {
        $transactionId = $this->generateTransactionId('esewa');

        $payment = Payment::create([
            'restaurant_id' => $order->restaurant_id,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'amount' => $order->total,
            'payment_method' => 'esewa',
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'gateway_response' => [
                'esewa_id' => 'EW-' . Str::random(8),
                'phone' => $data['phone'] ?? null,
            ],
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'message' => 'eSewa payment processed successfully (Demo)',
            'payment' => $payment,
        ];
    }

    public function simulateKhaltiPayment(Order $order, array $data): array
    {
        $transactionId = $this->generateTransactionId('khalti');

        $payment = Payment::create([
            'restaurant_id' => $order->restaurant_id,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'amount' => $order->total,
            'payment_method' => 'khalti',
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'gateway_response' => [
                'khalti_id' => 'KHL-' . Str::random(8),
                'token' => Str::random(32),
            ],
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'message' => 'Khalti payment processed successfully (Demo)',
            'payment' => $payment,
        ];
    }

    public function processCashPayment(Order $order): array
    {
        $transactionId = $this->generateTransactionId('cash');

        $payment = Payment::create([
            'restaurant_id' => $order->restaurant_id,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'amount' => $order->total,
            'payment_method' => 'cash',
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'message' => 'Cash payment recorded successfully',
            'payment' => $payment,
        ];
    }

    public function processCardPayment(Order $order, array $data): array
    {
        $transactionId = $this->generateTransactionId('card');

        $payment = Payment::create([
            'restaurant_id' => $order->restaurant_id,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'amount' => $order->total,
            'payment_method' => 'card',
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'gateway_response' => [
                'card_last_four' => substr($data['card_number'] ?? '0000', -4),
            ],
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'message' => 'Card payment processed successfully (Demo)',
            'payment' => $payment,
        ];
    }

    public function getPaymentStatus(string $transactionId): ?array
    {
        $payment = Payment::where('transaction_id', $transactionId)->first();

        if (! $payment) {
            return null;
        }

        return [
            'transaction_id' => $payment->transaction_id,
            'status' => $payment->status,
            'amount' => $payment->amount,
            'method' => $payment->payment_method,
            'paid_at' => $payment->paid_at,
        ];
    }
}
