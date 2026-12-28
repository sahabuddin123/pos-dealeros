<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ app()->getLocale() === 'bn' ? 'সেশন মেয়াদ শেষ (৪১৯)' : 'Session Expired (419)' }} — Dealer OS</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Hind Siliguri', sans-serif; background: linear-gradient(155deg, #EEF4FD 0%, #F7FAF5 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #0B1526; }
        .card { background: #fff; border: 1px solid #EAECF0; border-radius: 22px; padding: 32px 26px; max-width: 400px; width: 100%; text-align: center; box-shadow: 0 12px 30px rgba(11,21,38,0.06); }
        .ico { width: 58px; height: 58px; border-radius: 18px; background: #EEF4FD; color: #185FAD; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; margin-bottom: 14px; }
        h1 { font-size: 20px; margin: 0 0 8px; }
        p { font-size: 13.5px; color: #5B6B8C; margin: 0 0 22px; line-height: 1.5; }
        .btn { display: block; width: 100%; box-sizing: border-box; padding: 12px 16px; border-radius: 14px; font-weight: 700; font-size: 14px; text-decoration: none; background: #185FAD; color: #fff; border: 0; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="ico">419</div>
        <h1>{{ app()->getLocale() === 'bn' ? 'সেশনের মেয়াদ শেষ হয়েছে' : 'Session Expired' }}</h1>
        <p>{{ app()->getLocale() === 'bn' ? 'নিরাপত্তার কারণে ফর্মটি রিফ্রেশ করা প্রয়োজন। অনুগ্রহ করে পুনরায় লোড করুন।' : 'For security, please refresh the page and submit again.' }}</p>
        <button type="button" onclick="window.location.reload()" class="btn">{{ app()->getLocale() === 'bn' ? 'পৃষ্ঠা রিফ্রেশ করুন' : 'Refresh Page' }}</button>
    </div>
</body>
</html>
