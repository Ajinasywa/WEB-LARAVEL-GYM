@extends('admin.layouts.app')

@section('title', 'Detail Booking')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detail Booking</h1>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </div>
    <div class="card">
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Nama Member</dt>
                <dd class="col-sm-9">{{ $booking->user->name }}</dd>

                <dt class="col-sm-3">Email Member</dt>
                <dd class="col-sm-9">{{ $booking->user->email }}</dd>

                <dt class="col-sm-3">Kelas</dt>
                <dd class="col-sm-9">{{ $booking->schedule->class_name }}</dd>

                <dt class="col-sm-3">Trainer</dt>
                <dd class="col-sm-9">{{ $booking->schedule->trainer->name }}</dd>

                <dt class="col-sm-3">Hari</dt>
                <dd class="col-sm-9">{{ $booking->schedule->day }}</dd>

                <dt class="col-sm-3">Waktu</dt>
                <dd class="col-sm-9">{{ $booking->schedule->time }}</dd>

                <dt class="col-sm-3">Tanggal Booking</dt>
                <dd class="col-sm-9">{{ $booking->booking_date ? $booking->booking_date->format('d-m-Y H:i') : '-' }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="badge bg-{{ $booking->status_color }}">{{ ucfirst($booking->status) }}</span>
                </dd>

                <dt class="col-sm-3">Bukti Pembayaran</dt>
                <dd class="col-sm-9">
                    @if($booking->payment_proof)
                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank">Lihat Bukti</a>
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-3">Catatan</dt>
                <dd class="col-sm-9">{{ $booking->notes ?? '-' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection 