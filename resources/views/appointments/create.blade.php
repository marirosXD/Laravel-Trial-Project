@extends('layouts.app')

@section('content')
<h2>Book New Appointment</h2>

<form action="{{ route('appointments.store') }}" method="POST" id="appointmentForm">
    @csrf
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Patient <span class="text-danger">*</span></label>
            <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                <option value="">Select Patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                        {{ $patient->full_name }} ({{ $patient->category }})
                    </option>
                @endforeach
            </select>
            @error('patient_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Doctor <span class="text-danger">*</span></label>
            <select name="doctor_id" class="form-control @error('doctor_id') is-invalid @enderror" id="doctor_id" required>
                <option value="">Select Doctor</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" data-regular="{{ $doctor->regular_checkup_fee }}" data-specialized="{{ $doctor->specialized_consultation_fee }}">
                        {{ $doctor->name }} - {{ $doctor->specialization }} ({{ $doctor->status }})
                    </option>
                @endforeach
            </select>
            @error('doctor_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Consultation Type <span class="text-danger">*</span></label>
            <select name="consultation_type" class="form-control @error('consultation_type') is-invalid @enderror" id="consultation_type" required>
                <option value="Regular Checkup">Regular Checkup</option>
                <option value="Specialized Consultation">Specialized Consultation</option>
            </select>
            @error('consultation_type') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Estimated Fee</label>
            <input type="text" id="estimated_fee" class="form-control" readonly>
        </div>

        <div class="col-md-6 mb-3">
            <label>Room (Optional)</label>
            <select name="room_id" class="form-control">
                <option value="">No Room Assigned</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->room_name }} ({{ $room->room_type }})</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Appointment Date <span class="text-danger">*</span></label>
            <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" id="appointment_date" value="{{ old('appointment_date') }}" required>
            @error('appointment_date') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Start Time <span class="text-danger">*</span></label>
            <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" required>
            @error('start_time') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>End Time <span class="text-danger">*</span></label>
            <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" required>
            @error('end_time') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-12 mb-3">
            <label>Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div id="conflictWarning" class="alert alert-warning d-none"></div>

    <button type="submit" class="btn btn-success">Book Appointment</button>
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
</form>

@push('scripts')
<script>
$(document).ready(function() {
    // Calculate estimated fee
    function calculateFee() {
        var doctorId = $('#doctor_id').val();
        var consultationType = $('#consultation_type').val();
        
        if (doctorId && consultationType) {
            var doctor = $('#doctor_id option:selected');
            var fee = consultationType == 'Regular Checkup' 
                ? doctor.data('regular') 
                : doctor.data('specialized');
            $('#estimated_fee').val('$' + parseFloat(fee).toFixed(2));
        } else {
            $('#estimated_fee').val('');
        }
    }

    $('#doctor_id, #consultation_type').on('change', calculateFee);

    // Check for schedule conflicts
    function checkConflict() {
        var doctorId = $('#doctor_id').val();
        var date = $('#appointment_date').val();
        var startTime = $('#start_time').val();
        var endTime = $('#end_time').val();

        if (doctorId && date && startTime && endTime) {
            $.ajax({
                url: "{{ route('appointments.available-slots') }}",
                type: "GET",
                data: { doctor_id: doctorId, date: date },
                success: function(bookedSlots) {
                    var hasConflict = false;
                    var start = startTime;
                    var end = endTime;

                    for (var i = 0; i < bookedSlots.length; i++) {
                        var bookedStart = bookedSlots[i].start_time;
                        var bookedEnd = bookedSlots[i].end_time;
                        
                        if ((start >= bookedStart && start < bookedEnd) || 
                            (end > bookedStart && end <= bookedEnd) ||
                            (start <= bookedStart && end >= bookedEnd)) {
                            hasConflict = true;
                            break;
                        }
                    }

                    if (hasConflict) {
                        $('#conflictWarning').removeClass('d-none').text('Warning: This time slot conflicts with an existing appointment for this doctor!');
                    } else {
                        $('#conflictWarning').addClass('d-none');
                    }
                }
            });
        }
    }

    $('#doctor_id, #appointment_date, #start_time, #end_time').on('change', checkConflict);
});
</script>
@endpush
@endsection