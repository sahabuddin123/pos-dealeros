<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ app()->getLocale() === 'bn' ? 'পৃষ্ঠা পাওয়া যায়নি (৪০৪)' : 'Page Not Found (404)' }} — Dealer OS</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Hind Siliguri', sans-serif; background: linear-gradient(155deg, #EEF4FD 0%, #F7FAF5 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #0B1526; }
        .card { background: #fff; border: 1px solid #EAECF0; border-radius: 22px; padding: 32px 26px; max-width: 400px; width: 100%; text-align: center; box-shadow: 0 12px 30px rgba(11,21,38,0.06); }
        .ico { width: 58px; height: 58px; border-radius: 18px; background: #EEF4FD; color: #185FAD; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; margin-bottom: 14px; }
        h1 { font-size: 20px; margin: 0 0 8px; }
        p { font-size: 13.5px; color: #5B6B8C; margin: 0 0 22px; line-height: 1.5; }
        .btn { display: block; width: 100%; box-sizing: border-box; padding: 12px 16px; border-radius: 14px; font-weight: 700; font-size: 14px; text-decoration: none; margin-bottom: 10px; }
        .btn-primary { background: #185FAD; color: #fff; }
        .btn-secondary { background: #EEF4FD; color: #185FAD; }
    </style>
</head>
<body>
    <div class="card">
        <div class="ico">404</div>
        <h1>{{ app()->getLocale() === 'bn' ? 'পৃষ্ঠাটি খুঁজে পাওয়া যায়নি' : 'Page Not Found' }}</h1>
        <p>{{ app()->getLocale() === 'bn' ? 'আপনি যে ঠিকানায় যেতে চাচ্ছেন তা পাওয়া যায়নি অথবা স্থানান্তর করা হয়েছে। আপনার সব ডেটা নিরাপদ আছে।' : 'The page you requested could not be found. Your business data is completely safe.' }}</p>
        <a href="{{ url('/home') }}" class="btn btn-primary">{{ app()->getLocale() === 'bn' ? 'হোম ড্যাশবোর্ডে ফিরুন' : 'Back to Dashboard' }}</a>
        <a href="{{ url('/pos/create') }}" class="btn btn-secondary">{{ app()->getLocale() === 'bn' ? 'POS কাউন্টারে যান' : 'Go to POS Counter' }}</a>
    </div>
</body>
</html>
