@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>User Management</h5>
                        <div class="ibox-tools">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addUserModal">
                                <i class="fa fa-plus"></i> Add New User
                            </button>
                        </div>
                    </div>
                    <div class="ibox-content">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                @if($user->role == 'admin')
                                                    <span class="badge badge-danger">Admin</span>
                                                @elseif($user->role == 'staff')
                                                    <span class="badge badge-info">Staff</span>
                                                @else
                                                    <span class="badge badge-primary">Faculty</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->department ?? 'N/A' }}</td>
                                            <td>
                                                @if($user->status == 1)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <button type="button" class="btn btn-white btn-sm" 
                                                    data-toggle="modal" 
                                                    data-target="#editUserModal{{ $user->id }}"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                @if($user->id != auth()->id())
                                                    <button type="button" class="btn btn-white btn-sm" 
                                                        onclick="deleteUser({{ $user->id }})"
                                                        title="Delete">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Edit User Modal -->
                                        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit User</h5>
                                                        <button type="button" class="close" data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>Name <span class="text-danger">*</span></label>
                                                                <input type="text" name="name" class="form-control" 
                                                                    value="{{ $user->name }}" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Email <span class="text-danger">*</span></label>
                                                                <input type="email" name="email" class="form-control" 
                                                                    value="{{ $user->email }}" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Password <small class="text-muted">(Leave blank to keep current)</small></label>
                                                                <input type="password" name="password" class="form-control" 
                                                                    placeholder="Enter new password">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Role <span class="text-danger">*</span></label>
                                                                <select name="role" class="form-control" required>
                                                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                                    <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                                                                    <option value="faculty" {{ $user->role == 'faculty' ? 'selected' : '' }}>Faculty</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Department</label>
                                                                <select name="department" class="form-control">
                                                                    <option value="">Select Department</option>
                                                                    @foreach($departments as $dept)
                                                                        <option value="{{ $dept->department_name }}" 
                                                                            {{ $user->department == $dept->department_name ? 'selected' : '' }}>
                                                                            {{ $dept->department_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Status <span class="text-danger">*</span></label>
                                                                <select name="status" class="form-control" required>
                                                                    <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                                                                    <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Inactive</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-white" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update User</button>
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
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                        </div>
                        <div class="form-group">
                            <label>Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password (min. 8 characters)" required>
                        </div>
                        <div class="form-group">
                            <label>Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-control" required>
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="staff">Staff</option>
                                <option value="faculty">Faculty</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Department</label>
                            <select name="department" class="form-control">
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->department_name }}">{{ $dept->department_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="deleteUserForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('scripts')
<script>
    function deleteUser(userId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deleteUserForm');
                form.action = '/users/' + userId;
                form.submit();
            }
        });
    }
</script>
@endsection
