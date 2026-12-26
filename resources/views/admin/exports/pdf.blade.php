<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} Poliklinik Kampus</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 10px; }
        .brand { color: #1269b3; font-size: 9px; font-weight: bold; letter-spacing: 1.5px; text-transform: uppercase; }
        h1 { margin: 7px 0 4px; font-size: 20px; }
        .meta { margin-bottom: 18px; color: #64748b; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 9px 7px; background: #273b82; color: #fff; text-align: left; font-size: 9px; }
        td { padding: 8px 7px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .empty { padding: 20px; text-align: center; color: #64748b; }
        footer { margin-top: 14px; color: #94a3b8; font-size: 8px; text-align: right; }
    </style>
</head>
<body>
    <p class="brand">Poliklinik Kampus</p>
    <h1>{{ $title }}</h1>
    <p class="meta">Dicetak {{ $generatedAt }} WIB · {{ count($rows) }} data</p>
    <table>
        <thead><tr>@foreach($headings as $heading)<th>{{ $heading }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td class="empty" colspan="{{ count($headings) }}">Belum ada data untuk ditampilkan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <footer>Dokumen ini dibuat otomatis oleh sistem.</footer>
</body>
</html>
