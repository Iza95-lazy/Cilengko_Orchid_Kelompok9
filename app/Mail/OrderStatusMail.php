<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $event = 'updated',
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Status Pesanan ' . $this->order->order_code . ' - ' . $this->headline(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
            with: [
                'headline' => $this->headline(),
                'intro' => $this->intro(),
            ],
        );
    }

    public function headline(): string
    {
        if ($this->event === 'created') {
            return 'Pesanan Berhasil Dibuat';
        }

        if ($this->event === 'paid') {
            return 'Pembayaran Dikonfirmasi';
        }

        if ($this->event === 'shipping') {
            return match ($this->order->order_status) {
                'shipped' => 'Pesanan Sedang Dikirim',
                'delivered' => 'Pesanan Telah Diterima',
                default => 'Status Pengiriman Diperbarui',
            };
        }

        return 'Status Pesanan Diperbarui';
    }

    public function intro(): string
    {
        if ($this->event === 'created') {
            return 'Terima kasih! Pesanan Anda dengan kode ' . $this->order->order_code . ' telah kami terima dan sedang menunggu pembayaran.';
        }

        if ($this->event === 'paid') {
            return 'Pembayaran untuk pesanan Anda telah kami konfirmasi. Pesanan akan segera kami proses dan kirimkan.';
        }

        if ($this->event === 'shipping') {
            return match ($this->order->order_status) {
                'shipped' => 'Pesanan Anda sedang dalam perjalanan menuju alamat pengiriman.',
                'delivered' => 'Pesanan Anda telah diterima. Terima kasih telah berbelanja di Cilengko Orchid.',
                default => 'Status pengiriman pesanan Anda telah diperbarui.',
            };
        }

        return 'Status pesanan Anda telah diperbarui.';
    }
}
