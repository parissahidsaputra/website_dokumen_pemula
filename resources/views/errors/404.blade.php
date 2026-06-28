<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · Not Found · RizzDocs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #F8FAFC;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #111827;
        }
        .card {
            background: white;
            border: 1px solid #E5E7EB;
            border-radius: 20px;
            padding: 48px 40px;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 4px 24px rgb(0 0 0 / 0.06);
        }
        .icon-wrap {
            width: 72px; height: 72px;
            background: #EFF6FF;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
        }
        .code {
            font-size: 13px; font-weight: 700;
            color: #2563EB;
            background: #EFF6FF;
            padding: 3px 10px;
            border-radius: 99px;
            display: inline-block;
            margin-bottom: 14px;
            letter-spacing: 0.04em;
        }
        h1 { font-size: 22px; font-weight: 800; margin-bottom: 10px; letter-spacing: -0.02em; }
        p  { font-size: 14px; color: #6B7280; line-height: 1.6; margin-bottom: 28px; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px;
            background: #2563EB; color: white;
            border: none; border-radius: 10px;
            font-size: 14px; font-weight: 600;
            text-decoration: none; cursor: pointer;
            transition: background 0.15s;
        }
        .btn:hover { background: #1D4ED8; }
        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px;
            background: #F9FAFB; color: #374151;
            border: 1.5px solid #E5E7EB; border-radius: 10px;
            font-size: 14px; font-weight: 600;
            text-decoration: none; cursor: pointer;
            transition: background 0.15s;
            margin-right: 8px;
        }
        .btn-ghost:hover { background: #F3F4F6; }
        .logo { display: flex; align-items: center; gap: 8px; justify-content: center; margin-bottom: 32px; text-decoration: none; }
        .logo-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, #2563EB, #3B82F6);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 8px rgb(37 99 235 / 0.3);
        }
        .logo-text { font-size: 18px; font-weight: 800; color: #111827; letter-spacing: -0.02em; }
    </style>
</head>
<body>
    <a href="/" class="logo">
        <div class="logo-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <span class="logo-text">RizzDocs</span>
    </a>

    <div class="card">
        <div class="icon-wrap">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>

        <span class="code">404 · NOT FOUND</span>
        <h1>Document not found</h1>
        <p>The page or document you're looking for doesn't exist, may have been deleted, or you might have mistyped the URL.</p>

        <div>
            <a href="javascript:history.back()" class="btn-ghost">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                Go Back
            </a>
            <a href="/dashboard" class="btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Dashboard
            </a>
        </div>
    </div>
</body>
</html>
