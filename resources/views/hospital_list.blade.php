@extends('master')
@section('title', 'Hospital Wise')
@section('content')
        <div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
            Hospital Wise Doctor List in {{ucFirst($division->name)}}
        </div>

        @foreach($data as $item)
        <div class="bg-white p-3 text-center border-bottom">
        	<a class="text-decoration-none" href="{{route('doctor_list_by_hospital',$item->id)}}">{{$item->name}}, {{ucFirst($division->name)}}</a>
        </div>
        @endforeach

@endsection

