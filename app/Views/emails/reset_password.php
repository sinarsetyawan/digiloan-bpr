<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — <?= APP_NAME ?></title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 4px 24px rgba(15,23,42,.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background:#1d4ed8;padding:28px 32px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:20px;font-weight:700;"><?= esc(APP_NAME) ?></h1>
                            <p style="margin:6px 0 0;color:#dbeafe;font-size:13px;">Permintaan Reset Password</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:15px;">Halo <strong><?= esc($nama ?: 'Pengguna') ?></strong>,</p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
                                Kami menerima permintaan untuk mereset password akun Anda. Klik tombol di bawah ini untuk membuat password baru.
                            </p>
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto 24px;">
                                <tr>
                                    <td align="center" style="border-radius:10px;background:#1d4ed8;">
                                        <a href="<?= esc($link, 'attr') ?>" style="display:inline-block;padding:13px 28px;color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;border-radius:10px;">
                                            Ubah Password
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 8px;font-size:12px;color:#64748b;">
                                Atau salin tautan berikut ke browser Anda:
                            </p>
                            <p style="margin:0 0 20px;font-size:12px;word-break:break-all;">
                                <a href="<?= esc($link, 'attr') ?>" style="color:#1d4ed8;"><?= esc($link) ?></a>
                            </p>
                            <p style="margin:0 0 8px;font-size:13px;color:#475569;">
                                Tautan ini berlaku selama <strong>60 menit</strong> dan hanya dapat digunakan satu kali.
                            </p>
                            <p style="margin:0;font-size:13px;color:#475569;">
                                Jika Anda tidak meminta reset password, abaikan email ini — password Anda tidak akan berubah.
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="padding:18px 32px;background:#f8fafc;border-top:1px solid #e2e8f0;text-align:center;">
                            <p style="margin:0;font-size:11px;color:#94a3b8;">
                                &copy; <?= date('Y') ?> <?= esc(APP_NAME) ?> — Sistem Informasi Kredit
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
