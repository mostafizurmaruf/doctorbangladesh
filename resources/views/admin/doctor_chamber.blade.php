@include('admin.header')

<div class="content">
    <div class="container-fluid">

        <!-- Add Chamber Button -->
        <div class="mb-3 d-flex justify-content-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addChamberModal">
                + Add Chamber
            </button>
        </div>

        <!-- Add Chamber Modal -->
        <div class="modal fade" id="addChamberModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin_doctor_chamber_store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Add Doctor Chamber</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Doctor</label>
                                    <select name="doctor_id" class="form-control" required>
                                        <option value="" hidden>Select Doctor</option>
                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>Chamber Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Address</label>
                                    <input type="text" name="address" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label>Appointment Number</label>
                                    <input type="text" name="appointment_number" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Visiting Hour</label>
                                    <input type="text" name="visiting_hour" class="form-control" placeholder="6PM - 10PM">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button class="btn btn-success" type="submit">Add Chamber</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Chamber List Table -->
        <div class="table-responsive">
            <table id="dataTable" class="table table-bordered table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Doctor</th>
                        <th>Chamber Name</th>
                        <th>Address</th>
                        <th>Appointment No</th>
                        <th>Visiting Hour</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($chamber as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->doctor->name ?? 'N/A' }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->appointment_number }}</td>
                        <td>{{ $item->visiting_hour }}</td>
                        <td>
                            <div class="d-flex gap-2">

                                <!-- Edit Button -->
                                <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editChamber{{ $item->id }}">
                                    Edit
                                </button>

                                <!-- Delete -->
                                <form action="{{ route('admin_doctor_chamber_destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Chamber Modal -->
                    <div class="modal fade" id="editChamber{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('admin_doctor_chamber_update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Chamber</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label>Doctor</label>
                                                <select name="doctor_id" class="form-control" required>
                                                    @foreach($doctors as $doctor)
                                                        <option value="{{ $doctor->id }}"
                                                            {{ $item->doctor_id == $doctor->id ? 'selected' : '' }}>
                                                            {{ $doctor->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Chamber Name</label>
                                                <input type="text" name="name" class="form-control"
                                                       value="{{ $item->name }}" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label>Address</label>
                                                <input type="text" name="address" class="form-control"
                                                       value="{{ $item->address }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label>Appointment Number</label>
                                                <input type="text" name="appointment_number" class="form-control"
                                                       value="{{ $item->appointment_number }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label>Visiting Hour</label>
                                                <input type="text" name="visiting_hour" class="form-control"
                                                       value="{{ $item->visiting_hour }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.footer')
