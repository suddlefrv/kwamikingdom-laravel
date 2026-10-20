<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Yeni yorum onay bekliyor</title>
</head>
<body style="margin:0;background:#10151d;color:#e8edf3;font-family:Arial,sans-serif;">
    <div style="max-width:640px;margin:32px auto;padding:28px;background:#18212d;border:1px solid #2d3a4a;border-radius:12px;">
        <h1 style="margin-top:0;color:#f06455;font-size:22px;">Yeni yorum onay bekliyor</h1>
        <p>Kwami Kingdom’da yeni bir yorum moderasyon onayı bekliyor.</p>

        <div style="margin:24px 0;padding:18px;background:#111820;border-radius:8px;">
            <p style="margin:0 0 10px;"><strong>Yazan:</strong> {{ $comment->name ?: $comment->email ?: 'Bilinmeyen kullanıcı' }}</p>
            <p style="margin:0 0 10px;"><strong>E-posta:</strong> {{ $comment->email ?: 'Belirtilmemiş' }}</p>
            <p style="margin:0 0 10px;"><strong>Bölüm:</strong> {{ $comment->episode?->heading ?: 'Bölüm bilgisi yok' }}</p>
            <p style="margin:0;"><strong>Yorum:</strong><br>{{ $comment->content }}</p>
        </div>

        <a href="{{ url('/admin/comments/edit/' . $comment->id) }}"
           style="display:inline-block;padding:12px 18px;background:#f06455;color:#fff;text-decoration:none;border-radius:7px;">
            Yorumu incele ve onayla
        </a>
    </div>
</body>
</html>
