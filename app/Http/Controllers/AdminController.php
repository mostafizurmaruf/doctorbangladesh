<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Doctor, Hospital, Division, Speciality, Chamber};
use Illuminate\Support\Facades\{DB, File};

class AdminController extends Controller
{
    public function doctor(){
        $doctors = Doctor::get();
        return view('admin.doctor',compact('doctors'));
    }

    public function doctor_store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email',
            'mobile' => 'nullable|string|max:20|unique:doctors,mobile',
            'bm_dc_number' => 'nullable|string|max:50|unique:doctors,bm_dc_number',
            'degree' => 'nullable|string|max:255',
            'training' => 'nullable|string|max:255',
            'workplace' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'trxid' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'about_us' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
        ]);

        $doctor = new Doctor();
        $doctor->name = $request->name;
        $doctor->email = $request->email;
        $doctor->mobile = $request->mobile;
        $doctor->bm_dc_number = $request->bm_dc_number;
        $doctor->degree = $request->degree;
        $doctor->training = $request->training;
        $doctor->workplace = $request->workplace;
        $doctor->designation = $request->designation;
        $doctor->trxid = $request->trxid;
        $doctor->status = $request->status;
        $doctor->about_us = $request->about_us;

        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
            $doctor->image = $imageName;
        }

        $doctor->save();

        return redirect()->back()->with('success', 'Doctor added successfully.');
    }

    public function doctor_update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'nullable|string|max:20',
            'bm_dc_number' => 'nullable|string|max:50',
            'degree' => 'nullable|string|max:255',
            'training' => 'nullable|string|max:255',
            'workplace' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'trxid' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'about_us' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
        ]);

        // Update data
        $doctor->name = $request->name;
        $doctor->email = $request->email;
        $doctor->mobile = $request->mobile;
        $doctor->bm_dc_number = $request->bm_dc_number;
        $doctor->degree = $request->degree;
        $doctor->training = $request->training;
        $doctor->workplace = $request->workplace;
        $doctor->designation = $request->designation;
        $doctor->trxid = $request->trxid;
        $doctor->status = $request->status;
        $doctor->about_us = $request->about_us;

        // Image Upload
        if ($request->hasFile('image')) {
            // delete old image
            if ($doctor->image && File::exists(public_path('images/' . $doctor->image))) {
                File::delete(public_path('images/' . $doctor->image));
            }
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
            $doctor->image = $imageName;
        }

        $doctor->save();

        return redirect()->back()->with('success', 'Doctor updated successfully.');
    }

    public function doctor_destroy($id)
    {
        $doctor = Doctor::findOrFail($id);

        // delete image
        if ($doctor->image && File::exists(public_path('profiles/' . $doctor->image))) {
            File::delete(public_path('images/' . $doctor->image));
        }

        $doctor->delete();

        return redirect()->back()->with('success', 'Doctor deleted successfully.');
    }

    public function hospital(){
        $hospitals = Hospital::get();
        $division = Division::where('type','hospitals')->get();
        return view('admin.hospital',compact('hospitals','division'));
    }

    // Store new hospital
    public function hospital_store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|integer',
            'address' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
        ]);

        Hospital::create($data);
        return redirect()->back()->with('success', 'Hospital added successfully.');
    }

    // Update existing hospital
    public function hospital_update(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|integer',
            'address' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
        ]);

        $hospital->update($data);
        return redirect()->back()->with('success', 'Hospital updated successfully.');
    }

    // Delete hospital
    public function hospital_destroy($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->delete();
        return redirect()->back()->with('success', 'Hospital deleted successfully.');
    }

    public function speciality(){
        $specialities = Speciality::get();
        $division = Division::where('type','doctors')->get();
        return view('admin.speciality',compact('specialities','division'));
    }

    public function speciality_store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|integer',
        ]);

        Speciality::create($data);
        return redirect()->back()->with('success', 'Speciality added successfully.');
    }

    // Update existing speciality
    public function speciality_update(Request $request, $id)
    {
        $speciality = Speciality::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|integer',
        ]);

        $speciality->update($data);
        return redirect()->back()->with('success', 'Speciality updated successfully.');
    }

    // Delete speciality
    public function speciality_destroy($id)
    {
        $speciality = Speciality::findOrFail($id);
        $speciality->delete();
        return redirect()->back()->with('success', 'Speciality deleted successfully.');
    }

    public function doctor_hospital(){
        $doctors = Doctor::where('status','1')->get();
        $hospitals = Hospital::get();
        $doctorHospitals = DB::table('doctor_hospital')
            ->join('doctors', 'doctor_hospital.doctor_id', '=', 'doctors.id')
            ->join('hospitals', 'doctor_hospital.hospital_id', '=', 'hospitals.id')
            ->select(
                'doctor_hospital.id',
                'doctor_hospital.doctor_id',
                'doctor_hospital.hospital_id',
                'doctors.name as doctor_name',
                'hospitals.name as hospital_name'
            )
            ->get();
        return view('admin.doctor_hospital',compact('doctors', 'hospitals', 'doctorHospitals'));
    }

    public function doctor_hospital_store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => 'required|integer|max:255',
            'hospital_id' => 'required|integer',
        ]);

        DB::table('doctor_hospital')->insert($data);
        return redirect()->back()->with('success', 'Added successfully.');
    }

    public function doctor_hospital_destroy($id)
    {
        DB::table('doctor_hospital')->whereId($id)->delete();
        return redirect()->back()->with('success', 'Deleted successfully.');
    }

    public function doctor_speciality(){
        $doctors = Doctor::where('status','1')->get();
        $specialities = Speciality::get();
        $doctorSpecialities = DB::table('doctor_speciality')
            ->join('doctors', 'doctor_speciality.doctor_id', '=', 'doctors.id')
            ->join('specialities', 'doctor_speciality.speciality_id', '=', 'specialities.id')
            ->select(
                'doctor_speciality.id',
                'doctor_speciality.doctor_id',
                'doctor_speciality.speciality_id',
                'doctors.name as doctor_name',
                'specialities.name as speciality_name'
            )
            ->get();
        return view('admin.doctor_speciality',compact('doctors','specialities','doctorSpecialities'));
    }

    public function doctor_speciality_store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => 'required|integer|max:255',
            'speciality_id' => 'required|integer',
        ]);

        DB::table('doctor_speciality')->insert($data);
        return redirect()->back()->with('success', 'Added successfully.');
    }

    public function doctor_speciality_destroy($id)
    {
        DB::table('doctor_speciality')->whereId($id)->delete();
        return redirect()->back()->with('success', 'Deleted successfully.');
    }

    public function doctor_chamber(){
        $chamber = Chamber::get();
        $doctors = Doctor::where('status','1')->get();
        return view('admin.doctor_chamber',compact('chamber','doctors'));
    }

    public function doctor_chamber_store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'doctor_id' => 'required|integer',
            'address' => 'required|string',
            'appointment_number' => 'required|string',
            'visiting_hour' => 'required|string',
        ]);

        Chamber::create($data);
        return redirect()->back()->with('success', 'Chamber added successfully.');
    }

    // Update existing chamber
    public function doctor_chamber_update(Request $request, $id)
    {
        $chamber = Chamber::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'doctor_id' => 'required|integer',
            'address' => 'required|string',
            'appointment_number' => 'required|string',
            'visiting_hour' => 'required|string',
        ]);

        $chamber->update($data);
        return redirect()->back()->with('success', 'Chamber updated successfully.');
    }

    // Delete chamber
    public function doctor_chamber_destroy($id)
    {
        $chamber = Chamber::findOrFail($id);
        $chamber->delete();
        return redirect()->back()->with('success', 'Chamber deleted successfully.');
    }
}
