<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Appointment;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['appointment.patient', 'appointment.doctor'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function create($id)
    {
        // Find the appointment by ID
        $appointment = Appointment::with(['patient', 'doctor'])->find($id);
        
        // If appointment not found, redirect back with error
        if (!$appointment) {
            return redirect()->route('appointments.index')
                ->with('error', 'Appointment not found. Please select a valid appointment.');
        }
        
        return view('transactions.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
        ]);

        $appointment = Appointment::find($validated['appointment_id']);
        
        if (!$appointment) {
            return redirect()->back()->with('error', 'Appointment not found.');
        }
        
        $existingTransaction = Transaction::where('appointment_id', $appointment->id)->first();

        if ($existingTransaction) {
            return redirect()->back()
                ->with('error', 'Transaction already exists for this appointment.')
                ->withInput();
        }

        $paymentStatus = $validated['amount_paid'] >= $appointment->total_fee ? 'Paid' : 'Partial';

        Transaction::create([
            'appointment_id' => $validated['appointment_id'],
            'amount_paid' => $validated['amount_paid'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => $paymentStatus,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['appointment.patient', 'appointment.doctor', 'appointment.room']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'payment_status' => 'required|in:Paid,Pending,Partial',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['appointment.patient', 'appointment.doctor']);
        return view('transactions.receipt', compact('transaction'));
    }
}