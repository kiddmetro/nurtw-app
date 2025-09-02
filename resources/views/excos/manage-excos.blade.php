<x-layouts.app title="Manage-Excos">
    <div class="container-fluid">
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold fs-4 mb-3">All Excos</h3>
                <a href="{{ route('excos.create-excos') }}" class="btn" style="background-color: #19762d; color:white;">
                    Add New Exco
                </a>
            </div>

            <div class="row">
                <div class="col-12">
                    <table class="table table-striped">
                        <thead>
                            <tr class="highlight">
                                <th scope="col">ID</th>
                                <th scope="col">Exco Name</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Photo</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($excos as $exco)
                                <tr>
                                    <th scope="row">{{ $exco->id }}</th>
                                    <td>{{ $exco->name }}</td>
                                    <td>{{ $exco->phone_number ?? 'N/A' }}</td>
                                    <td>
                                        @if ($exco->passport)
                                            <img src="{{ asset('storage/' . $exco->passport) }}" alt="Photo" width="40">
                                         @else
                                            <img src="{{ asset('images/placeholder.png') }}" alt="Photo" width="200" class="rounded-circle border border-success" alt="Driver Photo">
                                         @endif
                                    </td>
                                    <td>
                                        @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                                         <a href="{{ route('excos.edit-exco', $exco->id) }}" class="action-btn text-decoration-none ">
                                                    <i class="bi bi-pencil edit-icon"></i>
                                                </a>
                                            <form action="{{ route('excos.destroy', $exco->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn" 
                                                    onclick="return confirm('Are you sure you want to delete this exco?')">
                                                    <i class="bi bi-trash delete-icon"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Excos found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
