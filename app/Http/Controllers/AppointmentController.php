<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor', 'room'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(15);
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = Doctor::where('status', 'Available')->orderBy('name')->get();
        $rooms = Room::where('is_available', true)->get();
        
        return view('appointments.create', compact('patients', 'doctors', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'room_id' => 'nullable|exists:rooms,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'consultation_type' => 'required|in:Regular Checkup,Specialized Consultation',
            'notes' => 'nullable|string',
        ]);

        // Check for doctor double-booking
        $conflict = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->whereNotIn('status', ['Cancelled', 'Completed'])
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', 'Doctor is already booked for this time slot.')
                ->withInput();
        }

        // Calculate total fee
        $doctor = Doctor::find($validated['doctor_id']);
        $totalFee = $validated['consultation_type'] == 'Regular Checkup' 
            ? $doctor->regular_checkup_fee 
            : $doctor->specialized_consultation_fee;

        $appointment = Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'room_id' => $validated['room_id'],
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'Pending',
            'total_fee' => $totalFee,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment booked successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'room', 'transaction', 'inventoryItems']);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = Doctor::orderBy('name')->get();
        $rooms = Room::all();
        
        return view('appointments.edit', compact('appointment', 'patients', 'doctors', 'rooms'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'room_id' => 'nullable|exists:rooms,id',
            'appointment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'status' => 'required|in:Pending,Confirmed,Ongoing,Completed,Cancelled',
            'notes' => 'nullable|string',
        ]);

        // Check for doctor double-booking (excluding current appointment)
        $conflict = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('id', '!=', $appointment->id)
            ->where('appointment_date', $validated['appointment_date'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->whereNotIn('status', ['Cancelled', 'Completed'])
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', 'Doctor is already booked for this time slot.')
                ->withInput();
        }

        $oldStatus = $appointment->status;
        $appointment->update($validated);

        // Update patient appointment count when completed
        if ($oldStatus != 'Completed' && $validated['status'] == 'Completed') {
            $appointment->updatePatientAppointmentCount();
        }

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    public function addInventory(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'quantity_used' => 'required|integer|min:1',
        ]);

        $inventory = Inventory::find($validated['inventory_id']);
        
        if (!$inventory->deductStock($validated['quantity_used'])) {
            return redirect()->back()
                ->with('error', 'Insufficient stock for ' . $inventory->item_name);
        }

        $appointment->inventoryItems()->attach($validated['inventory_id'], [
            'quantity_used' => $validated['quantity_used']
        ]);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Inventory added to appointment.');
    }

    public function getAvailableSlots(Request $request)
    {
        $doctorId = $request->doctor_id;
        $date = $request->date;

        if (!$doctorId || !$date) {
            return response()->json([]);
        }

        $bookedSlots = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['Cancelled', 'Completed'])
            ->get(['start_time', 'end_time']);

        return response()->json($bookedSlots);
    }

    public function confirm(Appointment $appointment)
{
    $appointment->update([
        'status' => 'Confirmed'
    ]);
    
    return redirect()->back()->with('success', 'Appointment confirmed successfully.');
}

public function start(Appointment $appointment)
{
    $appointment->update([
        'status' => 'Ongoing'
    ]);
    
    return redirect()->back()->with('success', 'Appointment started.');
}

public function complete(Appointment $appointment)
{
    $appointment->update([
        'status' => 'Completed'
    ]);
    
    // Update patient appointment count
    $appointment->updatePatientAppointmentCount();
    
    return redirect()->back()->with('success', 'Appointment completed.');
}

public function cancel(Appointment $appointment)
{
    $appointment->update([
        'status' => 'Cancelled'
    ]);
    
    return redirect()->back()->with('success', 'Appointment cancelled.');
}
}