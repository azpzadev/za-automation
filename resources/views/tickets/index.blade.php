<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Za Ticket System</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Pyidaungsu', 'Segoe UI', system-ui, sans-serif;
            background: #f4f7fa; color: #2c3e50; margin: 0; padding: 40px 20px;
        }
        .wrap { max-width: 760px; margin: 0 auto; }
        h1 { margin: 0 0 4px; color: #2980b9; }
        .sub { color: #7f8c8d; margin-bottom: 24px; }
        .card { background: #fff; border-radius: 10px; padding: 24px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 24px; }
        label { display:block; font-weight:600; margin: 12px 0 6px; }
        input, textarea {
            width: 100%; padding: 10px 12px; border:1px solid #d0d7de;
            border-radius:6px; font: inherit; font-size:1rem;
        }
        textarea { min-height: 120px; resize: vertical; }
        button {
            background:#2980b9; color:#fff; border:0; padding:12px 20px;
            border-radius:6px; font-size:1rem; cursor:pointer; margin-top:16px;
        }
        button:hover { background:#21618c; }
        .flash {
            background:#eafaf1; border:1px solid #27ae60; color:#1e7e3e;
            padding:12px 16px; border-radius:6px; margin-bottom:20px;
        }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:10px 8px; border-bottom:1px solid #eee; font-size:0.92rem; vertical-align: top; }
        th { color:#7f8c8d; font-weight:600; font-size:0.78rem; text-transform:uppercase; }
        .pill { display:inline-block; padding:2px 10px; border-radius:999px; font-size:0.78rem; }
        .pill.sent { background:#eafaf1; color:#1e7e3e; }
        .pill.open { background:#fef3c7; color:#92400e; }
        .pill.webhook_failed { background:#fee2e2; color:#991b1b; }
        code { background:#f1f3f5; padding:1px 6px; border-radius:4px; font-size:0.85em; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Za Ticket System</h1>
    <div class="sub">Customer ticket submission → n8n → AI pipeline</div>

    @if (session('success'))
        <div class="flash">✓ {{ session('success') }}</div>
    @endif

    <div class="card">
        <h2 style="margin-top:0">Submit a new ticket</h2>
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            <label for="title_mm">Title (မြန်မာလို)</label>
            <input type="text" id="title_mm" name="title_mm" required
                   placeholder="ဥပမာ: login API ထည့်ပါ"
                   value="{{ old('title_mm') }}">

            <label for="body_mm">Description (မြန်မာလို)</label>
            <textarea id="body_mm" name="body_mm" required
                      placeholder="ဥပမာ: email + password နဲ့ login လုပ်ချင်ပါတယ်...">{{ old('body_mm') }}</textarea>

            <button type="submit">Submit ticket</button>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0">Recent tickets</h2>
        @if ($tickets->isEmpty())
            <p style="color:#7f8c8d">No tickets yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($tickets as $t)
                    <tr>
                        <td><code>{{ $t->ticket_id }}</code></td>
                        <td>{{ $t->title_mm }}</td>
                        <td><span class="pill {{ $t->status }}">{{ $t->status }}</span></td>
                        <td>{{ $t->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
</body>
</html>
