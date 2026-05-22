@extends('layouts.app')

@section('content')
<h2>Transaction Details</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Payment Information</div>
            <div class="card-body">
                <p><strong>Transaction ID:</strong> {{ $transaction->id }}</p>
                <p><strong>Amount Paid:</strong> ${{ number_format($transaction->amount_paid, 2) }}</p>
                <p><strong>Payment Method:</strong> {{ $transaction->payment_method }}</p>
                <p><strong>Payment Status:</strong> 
                    <span class="badge bg-{{ $transaction->payment_status == 'Paid' ? 'success' : ($transaction->payment_status == 'Partial' ? 'warning' : 'danger') }}">
                        {{ $transaction->payment_status }}
                    </span>
                </p>
                <p><strong>Date:</strong> {{ $transaction->created_at->format('F d, Y h:i A') }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Appointment Details</div>
            <div class="card-body">
                <p><strong>Patient:</strong> {{ $transaction->appointment->patient->full_name }}</p>
                <p><strong>Doctor:</strong> {{ $transaction->appointment->doctor->name }}</p>
                <p><strong>Date:</strong> {{ $transaction->appointment->appointment_date }}</p>
                <p><strong>Total Fee:</strong> ${{ number_format($transaction->appointment->total_fee, 2) }}</p>
                <p><strong>Balance:</strong> 
                    @php $balance = $transaction->appointment->total_fee - $transaction->amount_paid; @endphp
                    @if($balance > 0)
                        <span class="text-danger">${{ number_format($balance, 2) }}</span>
                    @else
                        <span class="text-success">Paid in Full</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back to Billing</a>
<a href="{{ route('transactions.receipt', $transaction) }}" class="btn btn-primary" target="_blank">Print Receipt</a>
@endsection