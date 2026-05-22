@extends('layouts.app')

@section('content')
<h2>Edit Patient</h2>

<form action="{{ route('patients.update', $patient) }}" method="POST">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $patient->first_name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $patient->last_name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" required>
        </div>
        <div class="col-md-12 mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ old('address', $patient->address) }}</textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="Adult" {{ $patient->category == 'Adult' ? 'selected' : '' }}>Adult</option>
                <option value="Child" {{ $patient->category == 'Child' ? 'selected' : '' }}>Child</option>
                <option value="Senior" {{ $patient->category == 'Senior' ? 'selected' : '' }}>Senior</option>
                <option value="PWD" {{ $patient->category == 'PWD' ? 'selected' : '' }}>PWD</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Allergies</label>
            <input type="text" name="allergies" class="form-control" value="{{ old('allergies', $patient->allergies) }}">
        </div>
        <div class="col-md-12 mb-3">
            <label>Medical Notes</label>
            <textarea name="medical_notes" class="form-control">{{ old('medical_notes', $patient->medical_notes) }}</textarea>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Update Patient</button>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection