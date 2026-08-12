<?php
// Simple deployment checker - visit /version.php to see live status
$version_file = __DIR__ . '/version.txt';
$version_info = file_exists($version_file) ? file_get_contents($version_file) : null;
$lines = $version_info ? explode("\n", trim($version_info)) : [];

$commit  = isset($lines[0]) ? $lines[0] : 'N/A';
$message = isset($lines[1]) ? $lines[1] : 'N/A';
$date    = isset($lines[2]) ? $lines[2] : 'N/A';
$branch  = isset($lines[3]) ? $lines[3] : 'main';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deployment Status — Salient Web Solutions</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 40px;
            max-width: 560px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .logo {
            font-size: 13px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 24px;
        }
        h1 {
            font-size: 22px;
            color: #f8fafc;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dot {
            width: 10px; height: 10px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 2s infinite;
            flex-shrink: 0;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }
        .row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid #1e293b;
            gap: 16px;
        }
        .row:last-child { border-bottom: none; }
        .label {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            flex-shrink: 0;
        }
        .value {
            color: #e2e8f0;
            font-size: 14px;
            text-align: right;
            word-break: break-all;
        }
        .commit { font-family: monospace; color: #818cf8; font-size: 13px; }
        .badge {
            display: inline-block;
            background: #166534;
            color: #86efac;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .refresh {
            margin-top: 28px;
            text-align: center;
        }
        .refresh a {
            color: #6366f1;
            text-decoration: none;
            font-size: 13px;
        }
        .refresh a:hover { text-decoration: underline; }
        .server-time {
            font-size: 11px;
            color: #475569;
            text-align: center;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">Salient Web Solutions</div>
        <h1><span class="dot"></span> Deployment Status</h1>

        <div style="background:#0f172a; border-radius:10px; padding:20px;">
            <div class="row">
                <span class="label">Status</span>
                <span class="value"><span class="badge">✓ Live</span></span>
            </div>
            <div class="row">
                <span class="label">Branch</span>
                <span class="value"><?= htmlspecialchars($branch) ?></span>
            </div>
            <div class="row">
                <span class="label">Commit</span>
                <span class="value commit"><?= htmlspecialchars(substr($commit, 0, 12)) ?></span>
            </div>
            <div class="row">
                <span class="label">Message</span>
                <span class="value"><?= htmlspecialchars($message) ?></span>
            </div>
            <div class="row">
                <span class="label">Deployed</span>
                <span class="value"><?= htmlspecialchars($date) ?></span>
            </div>
            <div class="row">
                <span class="label">PHP</span>
                <span class="value"><?= phpversion() ?></span>
            </div>
        </div>

        <div class="refresh">
            <a href="/version.php">↻ Refresh</a>
        </div>
        <div class="server-time">Server time: <?= date('d M Y, H:i:s') ?> UTC</div>
    </div>
</body>
</html>
