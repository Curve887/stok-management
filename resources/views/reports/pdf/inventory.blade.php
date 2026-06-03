<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ $title }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    th { background: #f5f5f5; }
    h1 { font-size: 18px; margin-bottom: 4px; }
    .meta { color: #666; font-size: 11px; }
  </style>
</head>
<body>
  <h1>{{ $title }}</h1>
  <p class="meta">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
  <table>
    <thead>
      <tr>
        <th>Kode Part</th>
        <th>Nama Barang</th>
        <th>UOM</th>
        <th>Stok</th>
        <th>Min. Stok</th>
        <th>Lokasi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
        <tr>
          <td>{{ $item->part_code }}</td>
          <td>{{ $item->item_name }}</td>
          <td>{{ $item->uom }}</td>
          <td>{{ $item->current_stock }}</td>
          <td>{{ $item->minimum_stock }}</td>
          <td>{{ $item->location ?? '-' }}</td>
        </tr>
      @empty
        <tr><td colspan="6">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
