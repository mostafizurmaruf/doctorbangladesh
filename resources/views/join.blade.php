@extends('master')
@section('title', 'Join Doctor')
@section('content')
        <div class="bg-white text-dark fw-bold text-center py-2 fs-6 mt-3 mb-3">
            Disclaimer
        </div>

        <div class="bg-white p-3 mb-3 border-bottom">
            <div class="border-bottom py-2 mb-3 fw-bold">বিশেষজ্ঞ ডাক্তার হিসেবে যোগ দিন</div>
            <div class="p-2">
                বাংলাদেশ জুড়ে লাখো রোগী প্রতিদিন গুগলে ডাক্তার খোঁজেন। আর সেই সার্চেই আমাদের ওয়েবসাইট আসে সবার আগে। যেখানে প্রতিদিন বাড়ছে ডাক্তার ও রোগীর সংযোগ। বিশেষজ্ঞ চিকিৎসক হিসেবে আজই যুক্ত হন গুগল সার্চে নাম্বার ওয়ান এই ওয়েবসাইটে। মাত্র এককালীন ১০২০ টাকা রেজিস্ট্রেশন ফি দিয়ে আপনি নিজের প্রোফাইল যুক্ত করতে পারবেন, যা বিকাশের মাধ্যমে দ্রুত পেমেন্ট করা যাবে। পরবর্তীতে, বিনামূল্যে আপনি যতবার ইচ্ছা ততবার প্রোফাইল আপডেট করতে পারবেন।
            </div>
        </div>

        <div class="bg-white p-3 mb-3 border-bottom">
            <div class="p-2 text-center">
                প্রথমে নিচে দেওয়া বিকাশ পেমেন্ট লিংকে ক্লিক করে <b>১০২০ টাকা</b> রেজিস্ট্রেশন ফি পেমেন্ট করুন। পেমেন্ট করার সময় Payment Reference-এ অবশ্যই ডাক্তারের নাম লিখবেন। ট্রানজেকশন আইডি কপি করে রাখবেন।
                <div><a href="{{route('payment')}}" class="btn btn-danger m-2">পেমেন্ট লিংক</a></div>
                পেমেন্ট সম্পন্ন হলে নিচের ফর্মে ডাক্তারের তথ্য, ছবি এবং বিকাশ ট্রানজেকশন আইডি পাঠিয়ে দিন। পাঠানোর পরবর্তী ২৪ ঘন্টার মধ্যে আপনাকে ওয়েবসাইটে যুক্ত করা হবে এবং ইমেইলে প্রোফাইলের লিঙ্ক পাঠিয়ে দেয়া হবে।
            </div>
        </div>

        <div class="bg-white p-3 mb-3 border-bottom">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <form action="{{ route('doctor_store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf

                <div class="col-12">
                    <label class="form-label">Doctor's Name *</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Enter doctor's full name" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Doctor's Email *</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Enter doctor's valid email" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Doctor's Mobile *</label>
                    <input type="text" name="mobile"
                           value="{{ old('mobile') }}"
                           class="form-control @error('mobile') is-invalid @enderror"
                           placeholder="Enter doctor's personal mobile number" required>
                    @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">BM&DC Number *</label>
                    <input type="text" name="bm_dc_number"
                           value="{{ old('bm_dc_number') }}"
                           class="form-control @error('bm_dc_number') is-invalid @enderror"
                           placeholder="Enter doctor's BM&DC registration number" required>
                    @error('bm_dc_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Degrees *</label>
                    <input type="text" name="degree"
                           value="{{ old('degree') }}"
                           class="form-control @error('degree') is-invalid @enderror"
                           placeholder="MBBS, FCPS, MD etc." required>
                    @error('degree') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Fellowships / Training</label>
                    <input type="text" name="training"
                           value="{{ old('training') }}"
                           class="form-control"
                           placeholder="FCPS (Medicine), MRCP, Training details">
                </div>

                <div class="col-12">
                    <label class="form-label">Specialty *</label>
                    <select class="form-control" name="speciality_id" required>
                        <option hidden>--Select--</option>
                        @foreach($speciality as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                    </select>
                    @error('specialty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Workplace *</label>
                    <input type="text" name="workplace"
                           value="{{ old('workplace') }}"
                           class="form-control @error('workplace') is-invalid @enderror"
                           placeholder="Example: Dhaka Medical College Hospital" required>
                    @error('workplace') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Designation & Department *</label>
                    <input type="text" name="designation"
                           value="{{ old('designation') }}"
                           class="form-control @error('designation') is-invalid @enderror"
                           placeholder="Assistant Professor (Medicine)" required>
                    @error('designation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Chamber Name *</label>
                    <input type="text" name="chamber_name"
                           value="{{ old('chamber_name') }}"
                           class="form-control @error('chamber_name') is-invalid @enderror"
                           placeholder="Popular Diagnostic Center, Dhanmondi" required>
                    @error('chamber_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Chamber Address *</label>
                    <input type="text" name="chamber_address"
                           value="{{ old('chamber_address') }}"
                           class="form-control @error('chamber_address') is-invalid @enderror"
                           placeholder="House #16, Road #2, Dhaka" required>
                    @error('chamber_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Visiting Hour *</label>
                    <input type="text" name="visiting_hour"
                           value="{{ old('visiting_hour') }}"
                           class="form-control @error('visiting_hour') is-invalid @enderror"
                           placeholder="6 PM – 9 PM (Closed Friday)" required>
                    @error('visiting_hour') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Appointment Number *</label>
                    <input type="text" name="appointment_number"
                           value="{{ old('appointment_number') }}"
                           class="form-control @error('appointment_number') is-invalid @enderror"
                           placeholder="Appointment contact number" required>
                    @error('appointment_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">bKash Transaction ID *</label>
                    <input type="text" name="trxid"
                           value="{{ old('trxid') }}"
                           class="form-control @error('trxid') is-invalid @enderror"
                           placeholder="Example: AJQ0RI3LLI" required>
                    @error('trxid') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">এই ওয়েবসাইট সম্পর্কে কিভাবে জেনেছেন? *</label>
                    <input type="text" name="feedback"
                           value="{{ old('feedback') }}"
                           class="form-control @error('feedback') is-invalid @enderror"
                           placeholder="Facebook, Google, Friend etc." required>
                    @error('feedback') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Upload Photo *</label>
                    <input type="file" name="image"
                           class="form-control @error('image') is-invalid @enderror"
                           accept="image/*" required>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <button class="btn btn-primary w-100 py-2">সাবমিট করুন</button>
                </div>
            </form>

        </div>

        
@endsection

        