@extends('master')
@section('title', 'Speciality Wise')
@section('content')
        <div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
            Speciality Wise
        </div>

        <div class="bg-white p-3 mb-3 border-bottom">
            <div class="border-bottom py-2 mb-3 fw-bold">Specialist Doctors List in {{ucFirst($division->name)}}</div>
            <div class="p-2">
                Looking for a complete <b>doctor list in {{ucFirst($division->name)}}</b> ?
                You’re in the right place. Here you’ll find the most updated directory of <b>doctors in {{ucFirst($division->name)}}</b>, including leading specialists, top hospitals, and verified chamber information. Whether you need the best <b>doctor in {{ucFirst($division->name)}}</b>, a specific specialist, or a full {{ucFirst($division->name)}} doctor list, this guide helps you find the right doctor quickly and easily. Simply click on any specialty to explore experienced doctors, chamber details, appointment schedules, and more—so you can choose the right specialist for your healthcare needs without any hassle.
            </div>
        </div>
        @foreach($data as $item)
        <div class="bg-white p-3 text-center border-bottom">
            <a class="text-decoration-none" href="{{route('doctor_list_by_speciality',$item->id)}}">{{$item->name}} Specialist in {{ucFirst($division->name)}}</a>
        </div>
        @endforeach

@endsection

