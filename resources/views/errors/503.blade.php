<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ app()->getLocale() === 'bn' ? 'রক্ষণাবেক্ষণ চলছে' : 'Under Maintenance' }} — Dealer OS</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Hind Siliguri', sans-serif; background: linear-gradient(155deg, #EEF4FD 0%, #F7FAF5 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #0B1526; }
        .card { background: #fff; border: 1px solid #EAECF0; border-radius: 22px; padding: 32px 26px; max-width: 400px; width: 100%; text-align: center; box-shadow: 0 12px 30px rgba(11,21,38,0.06); }
        .ico { width: 58px; height: 58px; border-radius: 18px; background: #EEF4FD; color: #185FAD; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; margin-bottom: 14px; }
        h1 { font-size: 20px; margin: 0 0 8px; }
        p { font-size: 13.5px; color: #5B6B8C; margin: 0 0 22px; line-height: 1.5; }
        .btn { display: block; width: 100%; box-sizing: border-box; padding: 12px 16px; border-radius: 14px; font-weight: 700; font-size: 14px; text-decoration: none; margin-bottom: 10px; }
        .btn-primary { background: #16A34A; color: #fff; }
        .btn-secondary { background: #EEF4FD; color: #185FAD; }
    </style>
</head>
<body>
    <div class="card">
        <div class="ico">⚙</div>
        <h1>{{ app()->getLocale() === 'bn' ? 'রক্ষণাবেক্ষণ চলছে — শীঘ্রই ফিরছি' : 'Scheduled Maintenance' }}</h1>
        <p>{{ app()->getLocale() === 'bn' ? 'সিস্টেম আপডেট চলছে। আপনি অফলাইন POS মোডে বিল চালিয়ে যেতে পারেন।' : 'Quick server update in progress. Offline POS billing remains available.' }}</p>
        <a href="{{ url('/pos/create') }}" class="btn btn-primary">{{ app()->getLocale() === 'bn' ? 'অফলাইন POS মোডে যান' : 'Open Offline POS' }}</a>
        <a href="javascript:window.location.reload()" class="btn btn-secondary">{{ app()->getLocale() === 'bn' ? 'পুনরায় লোড করুন' : 'Reload' }}</a>
    </div>
</body>
</html>
