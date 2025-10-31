@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Activity Log</h2>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        @elseif(Auth::user()->role === 'kasir')
            <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
         @elseif(Auth::user()->role === 'owner')
            <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        @endif
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Deskripsi</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->created_at }}</td>
                    <td>{{ $log->user->nama ?? '-' }}</td>
                    <td>{{ $log->activity }}</td>
                    <td>{{ $log->description ?? '-' }}</td>
                    <td>{{ $log->ip_address }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $logs->links() }}
</div>
@endsection
