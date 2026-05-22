<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Patient;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        
        $todayAppointments = Appointment::whereDate('appointment_date', $today)->count();
        $pendingAppointments = Appointment::where('status', 'Pending')->count();
        $completedAppointments = Appointment::where('status', 'Completed')->count();
        $totalPatients = Patient::count();
        $availableDoctors = Doctor::where('status', 'Available')->count();
        $availableRooms = Room::where('is_available', true)->count();
        
        $clinicUtilizationRate = $availableDoctors > 0 
            ? round(($todayAppointments / ($availableDoctors * 8)) * 100, 2) 
            : 0;
        
        $recentAppointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $appointmentsByStatus = [
            'Pending' => Appointment::where('status', 'Pending')->count(),
            'Confirmed' => Appointment::where('status', 'Confirmed')->count(),
            'Ongoing' => Appointment::where('status', 'Ongoing')->count(),
            'Completed' => Appointment::where('status', 'Completed')->count(),
            'Cancelled' => Appointment::where('status', 'Cancelled')->count(),
        ];
        
        return view('dashboard', compact(
            'todayAppointments', 'pendingAppointments', 'completedAppointments',
            'totalPatients', 'availableDoctors', 'availableRooms',
            'clinicUtilizationRate', 'recentAppointments', 'appointmentsByStatus'
        ));
    }
}