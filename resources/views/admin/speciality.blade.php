@include('admin.header')
<!-- Main Content -->
<div class="content">
    <div class="container-fluid">

        <!-- Add Speciality Button -->
        <div class="mb-3 d-flex justify-content-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSpecialityModal">+ Add Speciality</button>
        </div>

        <!-- Add Speciality Modal -->
        <div class="modal fade" id="addSpecialityModal" tabindex="-1" aria-labelledby="addSpecialityModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="addSpecialityModalLabel">Add Speciality</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="{{ route('admin_speciality_store') }}" method="POST">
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
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Add Speciality</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Speciality Table -->
        <div class="table-responsive">
            <table id="dataTable" class="table table-bordered table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Division</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($specialities as $speciality)
                    <tr>
                        <td>{{ $speciality->id }}</td>
                        <td>{{ $speciality->name }}</td>
                        <td>{{ $speciality->division->name }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal{{ $speciality->id }}">Edit</button>
                                <form action="{{ route('admin_speciality_destroy', $speciality->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $speciality->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $speciality->id }}" aria-hidden="true">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{ $speciality->id }}">Edit Speciality</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <form action="{{ route('admin_speciality_update', $speciality->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $speciality->name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Division</label>
                                        <select name="division_id" class="form-control" required>
                                            <option value="{{ $speciality->division->id }}" hidden>{{ $speciality->division->name }}</option>
                                            @foreach($division as $item)
                                            <option value="{{$item->id}}">{{$item->name}}</option>
                                            @endforeach
                                        </select>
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
