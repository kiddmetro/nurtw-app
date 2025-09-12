
<x-layouts.app title="Manage-User">
    <div class="container-fluid">
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold fs-4 mb-3">Manage Admin</h3>
                 @if(auth()->user()->role === 'superadmin')
                <a href="{{ route('users.create-user') }}" class="btn" style="background-color: #19762d; color:white;">
                    Add New Admin
                </a>
                @endif
            </div>

            <div class="row">
                <div class="col-12">
                    <table class="table table-striped">
                        <thead>
                            <tr class="highlight">
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Username</th>
                                <th scope="col">Role</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Photo</th>
                                @if(auth()->user()->role === 'superadmin')
                                <th scope="col">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <th scope="row">{{ $user->id }}</th>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td>{{ $user->phone_number ?? 'N/A' }}</td>
                                    <td>
                                        @if ($user->passport)
                                            <img src="{{ asset('storage/' . $user->passport) }}" alt="Photo" width="40">
                                        @else
                                        <img src="{{ asset('images/placeholder.png') }}" alt="Photo" width="200" class="rounded-circle border border-success" alt="Driver Photo">
                                        @endif
                                    </td>
                                    @if(auth()->user()->role === 'superadmin')
                                    <td>
                                           <!-- Edit button -->
                                                <a href="{{ route('users.edit-user', $user->id) }}" class="action-btn text-decoration-none ">
                                                    <i class="bi bi-pencil edit-icon"></i>
                                                </a>
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn" 
                                                        onclick="return confirm('Are you sure you want to delete this user?')">
                                                        <i class="bi bi-trash delete-icon"></i>
                                                    </button>
                                                </form>
                                    </td>
                                    @endif

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteLabel">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this user?
      </div>
      <div class="modal-footer">
        <form id="deleteForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Yes, Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

</x-layouts.app>
