<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;background:#0c0f13;padding:32px 16px;font:16px/1.6 Arial,sans-serif;color:#f3f6fb">
    <div style="max-width:510px;margin:auto;background:#14181e;border:1px solid #282e37;padding:32px;border-radius:20px">
        <strong style="color:#56efc4">{{ config('brand.name') }}</strong>
        <h1 style="font-size:26px;margin:22px 0 0">{{ $title }}</h1>
        <p>{{ $description }}</p>
        <p><a href="{{ $url }}" style="display:inline-block;background:#56efc4;color:#09241d;text-decoration:none;padding:12px 20px;border-radius:10px;font-weight:bold">{{ $action }}</a></p>
        <p>{{ __('Ссылка действует :minutes мин. Если кнопка не работает, скопируйте адрес в браузер.', ['minutes' => $minutes]) }}</p>
        <p style="font-size:13px;word-break:break-all;color:#56efc4">{{ $url }}</p>
        <p style="font-size:14px;color:#a1abbb">{{ __('Письмо отправлено на :email. Если вы не запрашивали это действие, проигнорируйте письмо.', ['email' => $email]) }}</p>
    </div>
</body>
</html>
