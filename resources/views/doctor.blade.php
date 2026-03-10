@extends('master')
@section('title', $data['name'])
@section('content')


{{-- Doctor Info --}}
<div class="bg-white p-3 mb-3 text-center mt-3 border-bottom">
    <img src="{{ asset('images/' . ($data['image'] ?? 'doctor.png')) }}" class="rounded border border-2 border-secondary" style="width: 100px; height: 130px; object-fit: cover;">
    <div class="mt-2">
        <p class="text-success fw-bold fs-5 mb-1">{{ $data['name'] }}</p>
        <p class="text-secondary mb-1">{{ $data['degree'] }}</p>
        <p class="text-danger mb-1">
            {{-- Specialties --}}
            @foreach($data['specialties'] as $specialty)
                {{ $specialty['name'] }}@if(!$loop->last), @endif
            @endforeach
        </p>
         <p class="fw-bold mb-1">{{ $data['designation'] }}</p>
        <p class="text-secondary mb-3">{{ $data['workplace'] }}</p>
        <a href="tel:{{$data['mobile']}}" class="btn btn-primary py-2 px-4 mt-3">Call Now</a>
    </div>
</div>
{{-- Chambers --}}
@foreach($data['chambers'] as $chamber)
  	<div class="bg-white p-3 mb-1 text-center border-bottom">
  		<div class="border-bottom py-2 mb-3 fw-bold">Chamber & Appointment</div>
  		<p class="mb-1"><strong class="text-success">{{ $chamber['name'] }}</strong></p>
        <p class="mb-1">Address: {{ $chamber['address'] }}</p>
        <p class="mb-1">Appointment Number: {{ $chamber['appointment_number'] }}</p>
        <p class="mb-0"><strong>Visiting Hour: {{ $chamber['visiting_hour'] }}</strong></p>
    </div>
@endforeach

<div class="bg-white p-3 mb-3 border-bottom">
    <div class="border-bottom py-2 mb-3 fw-bold h5 text-center">About {{ $data['name'] }}</div>
    <div class="p-2">
        {{ $data['about_us'] }}
    </div>
</div>

@endsection
