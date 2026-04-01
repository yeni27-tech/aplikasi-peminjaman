@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr><th>No</th><th>User</th><th>Aktivitas</th><th>Keterangan</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $log)
                <tr>
                    <td>{{ ($data->currentPage() - 1) * $data->perPage() + $i + 1 }}</td>
                    <td>{{ $log->user->username ?? '-' }}</td>
                    <td>{{ $log->aktivitas }}</td>
                    <td>{{ $log->keterangan }}</td>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada log</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($data->hasPages())
    <div class="card-footer">{{ $data->links() }}</div>
    @endif
</div>
@endsection
