<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Division, Hospital, Speciality, Doctor, Chamber};
use DB;

class HomeController extends Controller
{
    public function home() {
        $data = Doctor::with(['specialties'])->limit(10)->latest()->active()->get();
        return view('home',compact('data'));
    }

    public function contact() {
        return view('contact');
    }

    public function ads() {
        return view('ads');
    }

    public function payment() {
        return view('payment');
    }

    public function about() {
        return view('about');
    }

    public function privacy() {
        return view('privacy');
    }

    public function disclaimer() {
        return view('disclaimer');
    }

    public function join() {
        $speciality = Speciality::get();
        return view('join',compact('speciality'));
    }

    public function doctor_store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'bm_dc_number' => 'required',
            'degree' => 'required',
            'speciality_id' => 'required',
            'workplace' => 'required',
            'designation' => 'required',
            'chamber_name' => 'required',
            'chamber_address' => 'required',
            'visiting_hour' => 'required',
            'appointment_number' => 'required',
            'trxid' => 'required',
            'image' => 'required|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('profiles', 'public');
        }

        $doctor = Doctor::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'bm_dc_number' => $request->bm_dc_number,
            'degree' => $request->degree,
            'training' => $request->training,
            'workplace' => $request->workplace,
            'designation' => $request->designation,
            'trxid' => $request->trxid,
            'feedback' => $request->feedback,
            'image' => $imagePath,
        ]);

        DB::table('doctor_speciality')->insert([
            'doctor_id' => $doctor->id,
            'speciality_id' => $request->speciality_id
        ]);

        Chamber::create([
            'doctor_id' => $doctor->id,
            'name' => $request->chamber_name,
            'address' => $request->chamber_address,
            'visiting_hour' => $request->visiting_hour,
            'appointment_number' => $request->appointment_number,
        ]);

        return redirect()->back()->with('success', 'Doctor submitted successfully');
    }

    public function speciality_list(Request $request){
        $division = Division::where('type','doctors')->whereId($request->id)->first();
        $data = Speciality::where('division_id',$division->id)->get();
        return view('speciality_list',compact('data','division'));
    }

    public function hospital_list(Request $request){
        $division = Division::where('type','hospitals')->whereId($request->id)->first();
        $data = Hospital::where('division_id',$division->id)->get();
        return view('hospital_list',compact('data','division'));
    }

    public function doctor_list_by_speciality(Request $request){
        $speciality = Speciality::with(['doctors.specialties','division'])->find($request->id);
        $data = [
            'speciality_name' => $speciality->name,
            'speciality_division' => $speciality->division->name,
            'doctors' => $speciality->doctors->map(function($doctor){
                return [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'degree' => $doctor->degree,
                    'designation' => $doctor->designation,
                    'workplace' => $doctor->workplace,
                    'image' => $doctor->image,
                    'specialities' => $doctor->specialties->map(function($specialty){
                        return [
                            'name' => $specialty->name
                        ];
                    })
                ];
            }),
        ];
        return view('doctor_list_by_speciality',compact('data'));
    }

    public function doctor_list_by_hospital(Request $request){
        $hospital = Hospital::with(['doctors.specialties'])->find($request->id);
        $data = [
            'hospital_name' => $hospital->name,
            'hospital_address' => $hospital->address,
            'hospital_mobile' => $hospital->mobile,
            'doctors' => $hospital->doctors->map(function($doctor){
                return [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'degree' => $doctor->degree,
                    'designation' => $doctor->designation,
                    'workplace' => $doctor->workplace,
                    'image' => $doctor->image,
                    'specialities' => $doctor->specialties->map(function($specialty){
                        return [
                            'name' => $specialty->name
                        ];
                    })
                ];
            }),
        ];
        return view('doctor_list_by_hospital',compact('data'));
    }

    public function doctor(Request $request){
        $data = Doctor::with('chambers','specialties','hospitals')->whereId($request->id)->active()->first();
        return view('doctor',compact('data'));
    }

    public function sitemap(){
        $urls = [];

        // Static pages
        $staticPages = [
            route('home'),
            route('contact'),
            route('ads'),
            route('payment'),
            route('about'),
            route('privacy'),
            route('disclaimer'),
            route('join'),
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => $page,
                'lastmod' => now()->toDateString(),
                'priority' => '1.0'
            ];
        }

        // Doctors
        $doctors = Doctor::where('status', 1)->get();
        foreach ($doctors as $doctor) {
            $urls[] = [
                'loc' => route('doctor', $doctor->id),
                'lastmod' => $doctor->updated_at->toDateString(),
                'priority' => '0.8'
            ];
        }

        // Hospitals
        $hospitals = Hospital::get();
        foreach ($hospitals as $hospital) {
            $urls[] = [
                'loc' => route('hospital_list', $hospital->id),
                'lastmod' => $hospital->updated_at->toDateString(),
                'priority' => '0.7'
            ];
        }

        // Specialities
        $specialities = Speciality::get();
        foreach ($specialities as $speciality) {
            $urls[] = [
                'loc' => route('speciality_list', $speciality->id),
                'lastmod' => $speciality->updated_at->toDateString(),
                'priority' => '0.7'
            ];
        }

        return response()->view('sitemap', compact('urls'))
                 ->header('Content-Type', 'text/xml');
    }
}
