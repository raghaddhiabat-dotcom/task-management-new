<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - غير مصرح بالدخول</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3f4f6;
            font-family: Tahoma, Arial, sans-serif;
            padding: 20px;
        }

        .error-card {
            background: white;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            text-align: center;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            color: #dc2626;
            font-size: 70px;
            margin: 0 0 15px;
        }

        h2 {
            color: #1f2937;
            font-size: 26px;
            margin: 0 0 15px;
        }

        p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .back-button {
            display: inline-block;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
        }

        .back-button:hover {
            background: #4338ca;
        }
    </style>
</head>

<body>
    <div class="error-card">
        <h1>403</h1>
        <h2>غير مصرح لك بالدخول</h2>
        <p>عذرًا، ليس لديك الصلاحية للوصول إلى هذه الصفحة.</p>

        <a href="{{ route('dashboard') }}" class="back-button">
            العودة إلى لوحة التحكم
        </a>
    </div>
</body>
</html>
