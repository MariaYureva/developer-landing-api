<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2 style="color:#111827;">Новое обращение с формы обратной связи</h2>

    <table cellpadding="6" style="border-collapse: collapse;">
        <tr><td style="color:#6b7280;">Имя:</td><td><strong>{{ $record['name'] }}</strong></td></tr>
        <tr><td style="color:#6b7280;">Email:</td><td>{{ $record['email'] }}</td></tr>
        <tr><td style="color:#6b7280;">Телефон:</td><td>{{ $record['phone'] }}</td></tr>
        <tr><td style="color:#6b7280;">Дата:</td><td>{{ $record['created_at'] }}</td></tr>
    </table>

    <h3>Комментарий</h3>
    <p style="background:#f3f4f6; padding:12px; border-radius:8px;">{{ $record['comment'] }}</p>

    @if ($ai !== null)
        <h3>AI-анализ (Claude)</h3>
        <ul>
            <li>Тональность: <strong>{{ $ai['sentiment'] }}</strong></li>
            <li>Категория: <strong>{{ $ai['category'] }}</strong></li>
            <li>Резюме: {{ $ai['summary'] }}</li>
        </ul>
        <h4>Черновик ответа</h4>
        <p style="background:#ecfdf5; padding:12px; border-radius:8px;">{{ $ai['suggested_reply'] }}</p>
    @else
        <p style="color:#6b7280;"><em>AI-анализ недоступен для этого обращения.</em></p>
    @endif
</body>
</html>
