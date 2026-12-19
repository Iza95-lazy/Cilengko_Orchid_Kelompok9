<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Balasan Pesan - Cilengko Orchid</title>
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
                            <h2 style="margin: 0 0 12px; font-size: 20px; color: #1e1e1e;">Halo {{ $contactMessage->sender_name }},</h2>
                            <p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6; color: #4b5563;">
                                Terima kasih telah menghubungi Cilengko Orchid. Berikut balasan dari tim kami:
                            </p>

                            <div style="margin: 0 0 24px; padding: 16px 20px; background-color: #f4fcff; border-left: 4px solid #76c143; border-radius: 8px; font-size: 15px; line-height: 1.6; color: #1e1e1e;">
                                {!! nl2br(e($replyBody)) !!}
                            </div>

                            <p style="margin: 0 0 8px; font-size: 13px; color: #6b7280;">Pesan Anda sebelumnya:</p>
                            <p style="margin: 0; padding: 12px 16px; background-color: #f9fafb; border-radius: 8px; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                {!! nl2br(e($contactMessage->body)) !!}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 16px 32px; background-color: #f9fafb; font-size: 12px; color: #9ca3af;">
                            Email otomatis dari Cilengko Orchid.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
