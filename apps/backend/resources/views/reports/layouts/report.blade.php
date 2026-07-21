<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Report' }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #003366; padding-bottom: 10px; }
        .header h1 { font-size: 16pt; color: #003366; margin: 0 0 5px; }
        .header .meta { font-size: 8pt; color: #888; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background-color: #003366; color: white; padding: 6px 8px; font-size: 9pt; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #ddd; font-size: 9pt; }
        tr:nth-child(even) td { background-color: #f5f5f5; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8pt; color: #888; border-top: 1px solid #ccc; padding-top: 5px; }
        .page-number:before { content: "Page " counter(page); }
        .totals { text-align: right; font-weight: bold; font-size: 10pt; margin-top: 10px; }
        .empty { text-align: center; padding: 30px; color: #888; font-style: italic; }
        .association { font-size: 18pt; font-weight: bold; color: #003366; }
    </style>
</head>
<body>
    <div class="header">
        <div class="association">{{ $associationName ?? 'Senior Citizens Association' }}</div>
        <h1>{{ $title }}</h1>
        <div class="meta">Generated: {{ $generatedAt }}</div>
    </div>

    @yield('content')

    <div class="footer">
        <span class="page-number"></span> &mdash; {{ $associationName ?? 'Senior Citizens Association' }}
    </div>
</body>
</html>
