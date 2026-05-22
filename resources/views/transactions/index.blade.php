@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Billing Center</h2>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Appointment Date</th>
            <th>Total Fee</th>
            <th>Amount Paid</th>
            <th>Balance</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $transaction)
        @php
            $balance = $transaction->appointment->total_fee - $transaction->amount_paid;
        @endphp
        <tr>
            <td>{{ $transaction->id }}</td>
            <td>{{ $transaction->appointment->patient->full_name }}</td>
            <td>{{ $transaction->appointment->doctor->name }}</td>
            <td>{{ $transaction->appointment->appointment_date }}</td>
            <td>${{ number_format($transaction->appointment->total_fee, 2) }}</td>
            <td>${{ number_format($transaction->amount_paid, 2) }}</td>
            <td>
                @if($balance > 0)
                    <span class="text-danger">${{ number_format($balance, 2) }}</span>
                @else
                    <span class="text-success">$0.00</span>
                @endif
            </td>
            <td>{{ $transaction->payment_method }}</td>
            <td>
                <span class="badge bg-{{ $transaction->payment_status == 'Paid' ? 'success' : ($transaction->payment_status == 'Partial' ? 'warning' : 'danger') }}">
                    {{ $transaction->payment_status }}
                </span>
            </td>
            <td>
                <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('transactions.receipt', $transaction) }}" class="btn btn-sm btn-primary" target="_blank">Receipt</a>
                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-sm btn-warning">Edit</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="10">No transactions found.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $transactions->links() }}
@endsection