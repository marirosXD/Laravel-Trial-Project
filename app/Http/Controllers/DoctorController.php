<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('name')->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'regular_checkup_fee' => 'required|numeric|min:0',
            'specialized_consultation_fee' => 'required|numeric|min:0',
            'clinic_schedule' => 'required|string',
            'status' => 'required|in:Available,On Leave,Fully Booked',
        ]);

        Doctor::create($validated);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['appointments' => function($query) {
            $query->with('patient')->orderBy('appointment_date', 'desc')->limit(10);
        }]);
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'regular_checkup_fee' => 'required|numeric|min:0',
            'specialized_consultation_fee' => 'required|numeric|min:0',
            'clinic_schedule' => 'required|string',
            'status' => 'required|in:Available,On Leave,Fully Booked',
        ]);

        $doctor->update($validated);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->appointments()->count() > 0) {
            return redirect()->route('doctors.index')
                ->with('error', 'Cannot delete doctor with existing appointments.');
        }
        
        $doctor->delete();
        return redirect()->route('doctors.index')
            ->with('success', 'Doctor deleted successfully.');
    }
}