<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .content {
            padding: 40px 30px;
            background: #ffffff;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }
        .message {
            font-size: 16px;
            line-height: 1.6;
            color: #666;
            margin-bottom: 30px;
        }
        .otp-container {
            text-align: center;
            margin: 30px 0;
        }
        .otp-code {
            display: inline-block;
            font-size: 36px;
            font-weight: bold;
            color: #007bff;
            background: #f8f9fa;
            padding: 20px 30px;
            border: 3px dashed #007bff;
            border-radius: 10px;
            letter-spacing: 8px;
            margin: 10px 0;
        }
        .otp-label {
            display: block;
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        .important-notes {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }
        .important-notes h3 {
            color: #856404;
            margin: 0 0 15px 0;
            font-size: 18px;
        }
        .important-notes ul {
            margin: 0;
            padding-left: 20px;
        }
        .important-notes li {
            color: #856404;
            margin-bottom: 8px;
        }
        .footer {
            background: #f8f9fa;
            text-align: center;
            padding: 30px 20px;
            color: #666;
            font-size: 14px;
        }
        .footer p {
            margin: 5px 0;
        }
        .company-logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .expire-time {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .expire-time strong {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="company-logo">AirNav Indonesia</div>
            <h1>Verifikasi Email</h1>
        </div>

        <div class="content">
            <div class="greeting">Halo, {{ $user->name }}!</div>

            <div class="message">
                Terima kasih telah mendaftar di sistem <strong>Event Management AirNav Indonesia</strong>.
                Untuk melengkapi proses registrasi dan mengaktifkan akun Anda, silakan verifikasi
                alamat email ini dengan memasukkan kode OTP berikut:
            </div>

            <div class="otp-container">
                <span class="otp-label">Kode Verifikasi OTP</span>
                <div class="otp-code">{{ $otpCode }}</div>
            </div>

            <div class="expire-time">
                <strong>Kode ini berlaku selama 10 menit</strong> dari waktu pengiriman email ini.
            </div>

            <div class="important-notes">
                <h3>Catatan Keamanan:</h3>
                <ul>
                    <li>Jangan bagikan kode OTP ini kepada siapapun</li>
                    <li>Tim AirNav tidak akan pernah meminta kode OTP melalui telepon atau SMS</li>
                    <li>Jika Anda tidak melakukan registrasi, abaikan email ini</li>
                    <li>Kode akan otomatis kedaluwarsa setelah 10 menit</li>
                </ul>
            </div>

            <div class="message">
                Jika Anda mengalami kesulitan atau memiliki pertanyaan, jangan ragu untuk
                menghubungi tim dukungan kami di
                <a href="mailto:support@airnav.co.id" style="color: #007bff;">support@airnav.co.id</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>&copy; {{ date('Y') }} Perum Lembaga Penyelenggara Pelayanan Navigasi Penerbangan Indonesia</strong></p>
            <p>AirNav Indonesia - Event Management System</p>
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                Email ini dikirim secara otomatis, mohon tidak membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>
