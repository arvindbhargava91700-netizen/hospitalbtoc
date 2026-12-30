<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $title }}</title>
  <style>
    body {
      font-family: DejaVu Sans, Arial, sans-serif;
      font-size: 11px;
      color: #1f2937;
      margin: 18px;
    }
    .header {
      border-bottom: 2px solid #0f766e;
      padding-bottom: 8px;
      margin-bottom: 14px;
    }
    .header h2 {
      margin: 0 0 4px;
      font-size: 18px;
      color: #0f766e;
    }
    .header p {
      margin: 0;
      font-size: 11px;
      color: #6b7280;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #d1d5db;
      padding: 6px 8px;
      text-align: left;
    }
    th {
      background-color: #0f766e;
      color: #ffffff;
      font-weight: bold;
    }
    tr:nth-child(even) td {
      background-color: #f9fafb;
    }
    .empty {
      text-align: center;
      color: #6b7280;
      padding: 20px;
    }
    @media print {
      body { margin: 10px; }
    }
  </style>
</head>
<body>
  @if (! ($forExcel ?? false))
    <div class="header">
      <h2>{{ $webSetting?->site_name ?? 'Max Cure Hospital' }} — {{ $title }}</h2>
      <p>Generated on {{ now()->format('d M Y, h:i A') }} | Total Records: {{ count($rows) }}</p>
    </div>
  @endif

  <table>
    <thead>
      <tr>
        @foreach ($headers as $header)
          <th>{{ $header }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @forelse ($rows as $row)
        <tr>
          @foreach ($row as $cell)
            <td>{{ $cell }}</td>
          @endforeach
        </tr>
      @empty
        <tr>
          <td colspan="{{ count($headers) }}" class="empty">No data available.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  @if ($autoPrint ?? false)
    <script>
      window.addEventListener('load', function () {
        window.print();
      });
    </script>
  @endif
</body>
</html>
