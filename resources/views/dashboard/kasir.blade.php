@extends('layouts.app')

@section('content')
    <h2>Dashboard Kasir</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5><a href="{{ route('members.index') }}">Registrasi Pelanggan</a></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5><a href="{{ route('transaksis.index') }}">Entri Transaksi</a></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5><a href="{{ route('laporan.index') }}">Generate Laporan</a></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5><a href="{{route('activity-logs.index')}}">Aktivitas Log</a></h5>
                </div>
            </div>
        </div>

    </div>
@endsection
