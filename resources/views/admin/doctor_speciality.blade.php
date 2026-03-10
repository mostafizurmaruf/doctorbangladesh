@include('admin.header')

<!-- Main Content -->
<div class="content">
    <div class="container-fluid">

        <!-- ===== Add Doctor Speciality Form ===== -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Assign Doctor to Speciality</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin_doctor_speciality_store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-5">
                            <label class="mb-1">Doctor</label>
                            <select name="doctor_id" class="form-control" required>
                                <option value="" hidden>-- Select Doctor --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label class="mb-1">Speciality</label>
                            <select name="speciality_id" class="form-control" required>
                                <option value="" hidden>-- Select Speciality --</option>
                                @foreach($specialities as $speciality)
                                    <option value="{{ $speciality->id }}">{{ $speciality->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ===== Doctor Speciality List ===== -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Doctor Speciality List</h5>
            </div>
            <div class="card-body table-responsive">
                <table id="dataTable" class="table table-bordered table-striped">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>ID</th>
                            <th>Doctor</th>
                            <th>Speciality</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doctorSpecialities as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->doctor_name }}</td>
                            <td>{{ $item->speciality_name }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin_doctor_speciality_destroy', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No Data Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@include('admin.footer')
