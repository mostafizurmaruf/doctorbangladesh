@include('admin.header')
<!-- Main Content -->
<div class="content">
    <div class="container-fluid">

        <!-- Add Hospital Button -->
        <div class="mb-3 d-flex justify-content-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addHospitalModal">+ Add Hospital</button>
        </div>

        <!-- Add Hospital Modal -->
        <div class="modal fade" id="addHospitalModal" tabindex="-1" aria-labelledby="addHospitalModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="addHospitalModalLabel">Add Hospital</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="{{ route('admin_hospital_store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>Division</label>
                            <select name="division_id" class="form-control" required>
                                @foreach($division as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Mobile</label>
                            <input type="text" name="mobile" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Add Hospital</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Hospital Table -->
        <div class="table-responsive">
            <table id="dataTable" class="table table-bordered table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Division</th>
                        <th>Address</th>
                        <th>Mobile</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hospitals as $hospital)
                    <tr>
                        <td>{{ $hospital->id }}</td>
                        <td>{{ $hospital->name }}</td>
                        <td>{{ $hospital->division->name }}</td>
                        <td>{{ $hospital->address }}</td>
                        <td>{{ $hospital->mobile }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal{{ $hospital->id }}">Edit</button>
                                <form action="{{ route('admin_hospital_destroy', $hospital->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $hospital->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $hospital->id }}" aria-hidden="true">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{ $hospital->id }}">Edit Hospital</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <form action="{{ route('admin_hospital_update', $hospital->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $hospital->name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Division ID</label>
                                        <select name="division_id" class="form-control" required>
                                            <option value="{{ $hospital->division->id }}" hidden>{{ $hospital->division->name }}</option>
                                            @foreach($division as $item)
                                            <option value="{{$item->id}}">{{$item->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Address</label>
                                        <input type="text" name="address" class="form-control" value="{{ $hospital->address }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label>Mobile</label>
                                        <input type="text" name="mobile" class="form-control" value="{{ $hospital->mobile }}">
                                    </div>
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
