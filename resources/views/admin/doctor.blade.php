@include('admin.header')
<!-- Main Content -->
<div class="content">
    <div class="container-fluid">
            <!-- Add Doctor Button -->
            <div class="mb-3 d-flex justify-content-end">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addDoctorModal">+ Add Doctor</button>
            </div>

            <!-- Add Doctor Modal -->
            <div class="modal fade" id="addDoctorModal" tabindex="-1" aria-labelledby="addDoctorModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="addDoctorModalLabel">Add Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form action="{{ route('admin_doctor_store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Mobile</label>
                                <input type="text" name="mobile" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>BM DC Number</label>
                                <input type="text" name="bm_dc_number" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Degree</label>
                                <input type="text" name="degree" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Training</label>
                                <input type="text" name="training" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Workplace</label>
                                <input type="text" name="workplace" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Designation</label>
                                <input type="text" name="designation" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>TrxID</label>
                                <input type="text" name="trxid" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Deactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Profile Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>About Us</label>
                            <textarea type="text" rows="4" name="about_us" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-success">Add Doctor</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="table-responsive">
                <table id="dataTable" class="table table-bordered table-striped">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th class="text-nowrap">Account</th>
                            <th class="text-nowrap">Information</th>
                            <th class="text-nowrap">TrxID</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($doctors as $doctor)
                        <tr>
                            <td>{{ $doctor->id }}</td>
                            <td><img src="{{ asset('images/' . ($doctor->image ?? 'doctor.png')) }}" width="84"></td>
                            <td class="text-nowrap">
                                <strong>Name :</strong> {{ $doctor->name }}<br>
                                <strong>Email :</strong> {{ $doctor->email }}<br>
                                <strong>Mobile :</strong> {{ $doctor->mobile }}
                            </td>
                            <td>
                                <strong>BM DC Number :</strong> {{ $doctor->bm_dc_number }}<br>
                                <strong>Degree :</strong> {{ $doctor->degree }}<br>
                                <strong>Training :</strong> {{ $doctor->training }}<br>
                                <strong>Workplace :</strong> {{ $doctor->workplace }}<br>
                                <strong>Designation :</strong> {{ $doctor->designation }}<br>
                                <strong>Feedback :</strong> {{ $doctor->feedback }}<br>
                            </td>
                            <td>{{ $doctor->trxid }}</td>
                            <td>
                                @if($doctor->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Deactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal{{ $doctor->id }}">Edit</button>
                                    <form action="{{ route('admin_doctor_destroy', $doctor->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $doctor->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $doctor->id }}" aria-hidden="true">
                          <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel{{ $doctor->id }}">Edit Doctor</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <form action="{{ route('admin_doctor_update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $doctor->name }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $doctor->email }}" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Mobile</label>
                                            <input type="text" name="mobile" class="form-control" value="{{ $doctor->mobile }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label>BM DC Number</label>
                                            <input type="text" name="bm_dc_number" class="form-control" value="{{ $doctor->bm_dc_number }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Degree</label>
                                            <input type="text" name="degree" class="form-control" value="{{ $doctor->degree }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Training</label>
                                            <input type="text" name="training" class="form-control" value="{{ $doctor->training }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Workplace</label>
                                            <input type="text" name="workplace" class="form-control" value="{{ $doctor->workplace }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Designation</label>
                                            <input type="text" name="designation" class="form-control" value="{{ $doctor->designation }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>TrxID</label>
                                            <input type="text" name="trxid" class="form-control" value="{{ $doctor->trxid }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Status</label>
                                            <select name="status" class="form-select">
                                                <option value="1" {{ $doctor->status ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ !$doctor->status ? 'selected' : '' }}>Deactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Profile Image</label>
                                        <input type="file" name="image" class="form-control">
                                        @if($doctor->image)
                                            <img src="{{ asset('images/' . $doctor->image) }}" width="80" class="mt-2">
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label>About Us</label>
                                        <textarea type="text" rows="4" name="about_us" class="form-control">{{ $doctor->about_us }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="submit" class="btn btn-primary">Save changes</button>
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
