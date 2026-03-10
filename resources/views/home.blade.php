@extends('master')
@section('title', env('APP_NAME'))
@section('content')
        <div class="bg-white text-dark fw-bold border-bottom text-center py-2 fs-6 mt-3">
            Newly Listed Doctors on Our Website
        </div>

        @foreach($data as $item)
        <div class="bg-white p-3 mb-1 text-center border-bottom">
            <img src="{{ asset('images/' . ($item['image'] ?? 'doctor.png')) }}" class="rounded border border-2 border-secondary" style="width: 100px; height: 130px; object-fit: cover;">
            <div class="mt-2">
                <a href="{{ route('doctor', $item['id']) }}" class="text-success text-decoration-none"><p class="fw-bold fs-5 mb-1">{{ $item['name'] }}</p></a>
                <p class="text-secondary mb-1">{{ $item['degree'] }}</p>
                <p class="text-danger mb-1">
                    {{-- Specialties --}}
                    @foreach($item['specialties'] as $specialty)
                        {{ $specialty['name'] }}@if(!$loop->last), @endif
                    @endforeach
                </p>
                <p class="fw-bold mb-1">{{ $item['designation'] }}</p>
                <p class="text-secondary mb-3">{{ $item['workplace'] }}</p>
                <a href="{{ route('doctor', $item['id']) }}" class="btn btn-primary py-2 px-4">See Chambers</a>
            </div>
        </div>
        @endforeach
        <div class="bg-white p-3 text-center mt-3 border-top">
            <p class="fw-bold fs-6 mb-2 text-dark">About {{env('APP_NAME')}}</p>
            <p class="text-secondary">{{env('APP_NAME')}} is a trusted doctor directory across Bangladesh, helping patients find qualified and experienced doctors with ease. View detailed profiles including specialties, chamber locations, fees, and visiting hours, and book a doctor’s appointment in just 5 minutes with {{env('APP_NAME')}}.</p>
        </div>
@endsection

        