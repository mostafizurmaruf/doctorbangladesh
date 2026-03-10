@extends('master')
@section('title', 'Hospital Wise')
@section('content')

<div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
    {{ $data['hospital_name'] }} Doctor List & Contact
</div>

{{-- Hospital Info --}}
<div class="bg-white p-3 mb-3 text-center border-bottom">
    <div class="border-bottom py-2 mb-3 fw-bold">Address & Contact</div>
    <div class="fw-bold">{{ $data['hospital_name'] }}</div>
    <div class="small">Address : {{ $data['hospital_address'] }}</div>
    <div class="small">Contact : {{ $data['hospital_mobile'] }}</div>
    <a href="tel:{{$data['hospital_mobile']}}" class="btn btn-primary btn-sm mt-3">CALL NOW</a>
</div>

<div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
    Doctor list of {{$data['hospital_name']}}
</div>

{{-- Doctors List --}}
@foreach($data['doctors'] as $doctor)
<div class="bg-white p-3 mb-1 text-center border-bottom">
    <img src="{{ asset('images/' . ($doctor['image'] ?? 'doctor.png')) }}" class="rounded border border-2 border-secondary" style="width: 100px; height: 130px; object-fit: cover;">
    <div class=" mt-2">
        <a href="{{ route('doctor', $doctor['id']) }}" class="text-success text-decoration-none"><p class="fw-bold fs-5 mb-1">{{ $doctor['name'] }}</p></a>
        <p class="text-secondary mb-1">{{ $doctor['degree'] }}</p>
        <p class="text-danger mb-1">
            {{-- Specialties --}}
            @foreach($doctor['specialities'] as $specialty)
                {{ $specialty['name'] }}@if(!$loop->last), @endif
            @endforeach
        </p>
        <p class="fw-bold mb-1">{{ $doctor['designation'] }}</p>
        <p class="text-secondary mb-3">{{ $doctor['workplace'] }}</p>
        <a href="{{ route('doctor', $doctor['id']) }}" class="btn btn-primary py-2 px-4">See Chambers</a>
    </div>
</div>
@endforeach

@endsection
