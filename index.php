<?php

$host        = htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'localhost');
$ip          = htmlspecialchars($_SERVER['SERVER_ADDR'] ?? '—');
$version     = htmlspecialchars(getenv('APP_VERSION') ?: '1');
$environment = htmlspecialchars(getenv('APP_ENV') ?: 'production');
$deployedAt  = htmlspecialchars(getenv('DEPLOYED_AT') ?: date('Y-m-d H:i:s') . ' UTC');

if ($_SERVER['REQUEST_URI'] === '/health') {
    header('Content-Type: application/json');
    echo json_encode([
        'status'  => 'ok',
        'version' => $version,
        'env'     => $environment,
    ]);
    exit;
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguard — Deployed Successfully</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #0c0e14;
            color: #e2e8f0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .card {
            background: #13151e;
            border: 1px solid #1e2130;
            border-radius: 16px;
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
        }

        .logo-text {
            font-size: 1.4rem;
            font-weight: 700;
            color: #f8fafc;
            letter-spacing: -0.02em;
        }

        .check {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 0 32px rgba(16, 185, 129, 0.3);
        }

        .check svg {
            width: 32px;
            height: 32px;
            stroke: #fff;
            stroke-width: 2.5;
            fill: none;
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #f8fafc;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .meta {
            background: #0c0e14;
            border: 1px solid #1e2130;
            border-radius: 10px;
            padding: 1.25rem 1.5rem;
            text-align: left;
            margin-bottom: 2rem;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.4rem 0;
            font-size: 0.875rem;
        }

        .meta-row + .meta-row {
            border-top: 1px solid #1e2130;
        }

        .meta-label {
            color: #64748b;
        }

        .meta-value {
            color: #e2e8f0;
            font-family: 'SFMono-Regular', Consolas, monospace;
            font-size: 0.825rem;
        }

        .badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 6px;
            padding: 0.15rem 0.6rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .footer {
            color: #334155;
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        .footer a {
            color: #475569;
            text-decoration: none;
        }

        .footer a:hover {
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <svg class="logo-icon" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="36" height="36" rx="8" fill="#6366f1"/>
                <path d="M10 12l8 12 8-12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M18 24V10" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            <span class="logo-text">Vanguard</span>
        </div>

        <div class="check">
            <svg viewBox="0 0 24 24">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h1>Service Deployed Successfully</h1>
        <p class="subtitle">Your application is live and running on Vanguard.</p>

        <div class="meta">
            <div class="meta-row">
                <span class="meta-label">Status</span>
                <span class="badge">Active</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Host</span>
                <span class="meta-value"><?= $host ?></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Version</span>
                <span class="meta-value">v<?= $version ?></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Environment</span>
                <span class="meta-value"><?= $environment ?></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Deployed</span>
                <span class="meta-value"><?= $deployedAt ?></span>
            </div>
        </div>

        <p class="footer">
            Managed by <a href="https://github.com/solutionforest/Vanguard" target="_blank">Vanguard</a>
            &mdash; Cloud deployment platform
        </p>
    </div>
</body>
</html>
