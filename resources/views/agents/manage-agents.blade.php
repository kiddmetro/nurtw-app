<x-layouts.app title="Manage-Agents">
    <div class="container-fluid">
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold fs-4 mb-3">All Agents</h3>
                <a href="{{ route('agents.create-agent') }}" class="btn" style="background-color: #19762d; color:white;">
                    Add New agent
                </a>
            </div>

            <div class="row">
                <div class="col-12">
                   <table class="table table-striped">
    <thead>
        <tr class="highlight">
            <th scope="col">ID</th>
            <th scope="col">Agent Name</th>
            <th scope="col">Username</th>
            <th scope="col">Phone</th>
            <th scope="col">State</th>
            <th scope="col">LGA</th>
            <th scope="col">Chapter</th>
            <th scope="col">Date Created</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($agents as $agent)
            <tr>
                <td>{{ $agent->id }}</td> {{-- from agents table --}}
                <td>{{ $agent->user->name }}</td>
                <td>{{ $agent->user->username }}</td>
                <td>{{ $agent->user->phone_number }}</td>
                <td>{{ $agent->state }}</td>
                <td>{{ $agent->lga }}</td>
                <td>{{ $agent->chapter }}</td>
                <td>{{ $agent->created_at->format('d M, Y') }}</td>
                <td>
                    @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
                     <a href="{{ route('agents.edit-agent', $agent->id) }}" class="action-btn text-decoration-none ">
                        <i class="bi bi-pencil edit-icon"></i>
                    </a>
                        <form action="{{ route('agents.destroy', $agent->user_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn" 
                                onclick="return confirm('Are you sure you want to delete this agent?')">
                                <i class="bi bi-trash delete-icon"></i>
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">No agents found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
