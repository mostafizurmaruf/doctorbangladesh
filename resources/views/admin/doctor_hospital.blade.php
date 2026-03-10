@include('admin.header')

<!-- Main Content -->
<div class="content">
    <div class="container-fluid">

        <!-- ===== Add Doctor Hospital Form ===== -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Assign Doctor to Hospital</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin_doctor_hospital_store') }}" method="POST">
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
                            <label class="mb-1">Hospital</label>
                            <select name="hospital_id" class="form-control" required>
                                <option value="" hidden>-- Select Hospital --</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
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

        <!-- ===== Doctor Hospital List ===== -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Doctor Hospital List</h5>
            </div>
            <div class="card-body table-responsive">
                <table id="dataTable" class="table table-bordered table-striped">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>ID</th>
                            <th>Doctor</th>
                            <th>Hospital</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doctorHospitals as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->doctor_name }}</td>
                            <td>{{ $item->hospital_name }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin_doctor_hospital_destroy', $item->id) }}" method="POST">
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
