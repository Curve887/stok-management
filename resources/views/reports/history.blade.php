@extends('layout.master')

@section('title', 'Laporan Saya - Management Stok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 mb-1">Laporan Saya</h1>
    <p class="text-secondary mb-0 small">Daftar laporan yang dibuat via queue. Unduh setelah status <strong>Selesai</strong>.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">Buat Laporan Baru</a>
    <a href="{{ route('reports.history') }}" class="btn btn-light">Refresh</a>
  </div>
</div>

@php
  $hasPending = $reports->contains(fn ($r) => in_array($r->status->value, ['pending', 'processing'], true));
@endphp

@if ($hasPending)
  <div class="alert alert-info">
  Beberapa laporan masih diproses. Pastikan <code>php artisan queue:work</code> berjalan, lalu klik <strong>Refresh</strong>.
  </div>
@endif

<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <th>Dibuat</th>
          <th>Jenis</th>
          <th>Format</th>
          <th>Status</th>
          <th>Selesai</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($reports as $report)
          <tr>
            <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $report->typeLabel() }}</td>
            <td class="text-uppercase">{{ $report->format }}</td>
            <td>
              <span class="badge {{ $report->status->badgeClass() }}">
                {{ $report->status->label() }}
              </span>
              @if ($report->status->value === 'failed' && $report->error_message)
                <div class="small text-danger mt-1">{{ Str::limit($report->error_message, 80) }}</div>
              @endif
            </td>
            <td>{{ $report->completed_at?->format('d/m/Y H:i') ?? '—' }}</td>
            <td class="text-end">
              @if ($report->isDownloadable())
                <a href="{{ route('reports.download', $report) }}" class="btn btn-sm btn-primary">
                  Unduh
                </a>
              @elseif ($report->status->value === 'failed')
                <span class="text-secondary small">—</span>
              @else
                <span class="text-secondary small">Menunggu…</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-5 text-secondary">
              Belum ada laporan via queue.
              <a href="{{ route('reports.index') }}">Buat laporan</a> dan centang <strong>Via Queue</strong>.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($reports->hasPages())
    <div class="card-footer">{{ $reports->links() }}</div>
  @endif
</div>
@endsection

@if ($hasPending ?? false)
@push('page-scripts')
<script>
  setTimeout(function () { window.location.reload(); }, 15000);
</script>
@endpush
@endif
