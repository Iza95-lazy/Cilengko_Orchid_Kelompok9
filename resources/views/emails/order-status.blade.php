<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $headline }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f2; font-family: Arial, Helvetica, sans-serif; color: #1e1e1e;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f2;">
        <tr>
            <td align="center" style="padding: 32px 16px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0"
                    style="width: 100%; max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden;">
                    <tr>
                        <td style="background-color: #76c143; padding: 24px 32px; color: #ffffff;">
                            <h1 style="margin: 0; font-size: 22px; font-weight: 700;">Cilengko Orchid</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px;">
                            <h2 style="margin: 0 0 12px; font-size: 20px; color: #1e1e1e;">{{ $headline }}</h2>
                            <p style="margin: 0; font-size: 15px; line-height: 1.6; color: #4b5563;">{{ $intro }}</p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin: 24px 0; border: 1px solid #e5e7eb; border-radius: 12px;">
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #6b7280; width: 45%;">Kode pesanan</td>
                                    <td style="padding: 12px 16px; font-size: 14px; font-weight: 700; color: #1e1e1e;">{{ $order->order_code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #6b7280; border-top: 1px solid #e5e7eb;">Status pembayaran</td>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #1e1e1e; border-top: 1px solid #e5e7eb;">
                                        {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'pending' ? 'Menunggu pembayaran' : ucfirst($order->payment_status)) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #6b7280; border-top: 1px solid #e5e7eb;">Status pengiriman</td>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #1e1e1e; border-top: 1px solid #e5e7eb;">
                                        {{ $order->order_status === 'pending' ? 'Menunggu pengiriman' : ($order->order_status === 'shipped' ? 'Dikirim' : ($order->order_status === 'delivered' ? 'Diterima' : ucfirst($order->order_status))) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #6b7280; border-top: 1px solid #e5e7eb;">Metode pembayaran</td>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #1e1e1e; border-top: 1px solid #e5e7eb;">{{ $order->payment_method }}</td>
                                </tr>
                            </table>

                            <h3 style="margin: 0 0 12px; font-size: 16px; color: #1e1e1e;">Detail pesanan</h3>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-bottom: 20px; font-size: 14px;">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td style="padding: 8px 0; border-bottom: 1px solid #f0f0f0; color: #1e1e1e;">
                                            {{ $item->product_name }} &times; {{ $item->quantity }}
                                        </td>
                                        <td style="padding: 8px 0; border-bottom: 1px solid #f0f0f0; color: #1e1e1e; text-align: right;">
                                            Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td style="padding: 12px 0 4px; font-weight: 700; color: #1e1e1e;">Total</td>
                                    <td style="padding: 12px 0 4px; font-weight: 700; color: #1e1e1e; text-align: right;">
                                        Rp{{ number_format($order->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                <strong>Alamat pengiriman:</strong><br>
                                {{ $order->business_name }} ({{ $order->contact_person }})<br>
                                {{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}<br>
                                WhatsApp: {{ $order->whatsapp }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 16px 32px; background-color: #f9fafb; font-size: 12px; color: #9ca3af;">
                            Email otomatis dari Cilengko Orchid. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
