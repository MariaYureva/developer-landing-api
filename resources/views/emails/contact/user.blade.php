<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2 style="color:#111827;">Здравствуйте, {{ $record['name'] }}!</h2>

    <p>Спасибо за обращение — оно получено и будет рассмотрено в ближайшее время.</p>

    <h3>Копия вашего сообщения</h3>
    <p style="background:#f3f4f6; padding:12px; border-radius:8px;">{{ $record['comment'] }}</p>

    <p style="color:#6b7280;">Контакты для связи: {{ $record['email'] }}, {{ $record['phone'] }}</p>

    <p>С уважением,<br>{{ config('contact.owner_name') }}</p>
</body>
</html>
