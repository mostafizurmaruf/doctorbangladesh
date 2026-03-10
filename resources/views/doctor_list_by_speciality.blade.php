@extends('master')
@section('title', 'Speciality Wise')
@section('content')

<div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
    Best {{$data['speciality_name']}} Specialist in {{$data['speciality_division']}}
</div>

<div class="bg-white text-dark text-center p-3 mt-3 mb-3">
    Looking for the best <b>{{$data['speciality_name']}} specialist or a trusted {{$data['speciality_name']}}</b> doctor in {{$data['speciality_division']}}? {{$data['speciality_name']}} is an effective and advanced medical approach that helps in accurate diagnosis, proper treatment, and overall well-being. Our list features experienced and skilled <b>{{$data['speciality_name']}} specialists in {{$data['speciality_division']}}</b> who have been providing safe and high-quality healthcare services for years.

    These {{$data['speciality_name']}} doctors are experts in treating a wide range of health conditions, including chronic pain, complex diseases, stress, physical weakness, neurological disorders, and other common and critical health issues. By using modern technology, advanced treatment methods, and personalized care plans, they ensure the best possible outcomes for patients.

    If you’re searching for who is the best <b>{{$data['speciality_name']}} doctor in {{$data['speciality_division']}}</b>, our selected specialists offer reliable, safe, and effective healthcare solutions tailored to your individual needs.
</div>

<div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
    List of the Best {{$data['speciality_name']}} Specialist in {{$data['speciality_division']}}
</div>

{{-- Doctors List --}}
@foreach($data['doctors'] as $doctor)
<div class="bg-white p-3 mb-1 text-center border-bottom">
    <img src="{{ asset('images/' . ($doctor['image'] ?? 'doctor.png')) }}" class="rounded border border-2 border-secondary" style="width: 100px; height: 130px; object-fit: cover;">
    <div class="mt-2">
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
