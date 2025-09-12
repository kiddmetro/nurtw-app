<x-layouts.app title="Dashboard">
    <div class="container-fluid">
        <div class="mb-3">
            <h3 class="fw-bold fs-4 mb-3">
                {{ Auth::user()->role === 'superadmin' ? 'Super Admin Dashboard' : 'Admin Dashboard' }}
            </h3>

            <!-- rows -->
          <div class="row">
                <!-- Card: Number of Agents -->
                <div class="col-12 col-md-3">
                    <div class="card border-0 members">
                        <div class="card-body py-4">
                            <h5 class="mb-2 fw-bold">Number of Agents</h5>
                            <p class="mb-2 fw-bold">
                                {{ $agentsCount }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card: Number of Excos -->
                <div class="col-12 col-md-3">
                    <div class="card border-0 members">
                        <div class="card-body py-4">
                            <h5 class="mb-2 fw-bold">Number of Excos</h5>
                            <p class="mb-2 fw-bold">
                                {{ $excosCount }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card: Number of Drivers -->
                <div class="col-12 col-md-3">
                    <div class="card border-0 members">
                        <div class="card-body py-4">
                            <h5 class="mb-2 fw-bold">Number of Drivers</h5>
                            <p class="mb-2 fw-bold">
                                {{ $driversCount }}
                            </p>
                        </div>
                    </div>
                </div>

                 <!-- Card: Number of Tricycle Riders -->
                <div class="col-12 col-md-3">
                    <div class="card border-0 members">
                        <div class="card-body py-4">
                            <h5 class="mb-2 fw-bold">Number of Tricycle Riders</h5>
                            <p class="mb-2 fw-bold">
                                10
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card: Number of Admins (Only for Super Admin) -->
                @if(auth()->user()->role === 'superadmin')
                <div class="col-12 col-md-3">
                    <div class="card border-0 members">
                        <div class="card-body py-4">
                            <h5 class="mb-2 fw-bold">Number of Admins</h5>
                            <p class="mb-2 fw-bold">
                                {{ $adminsCount }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <h3 class="fw-bold fs-4 my-3">Driver Registration Overview
            </h3>
                <div class="row">
                <div class="col-12">
                    <table class="table table-striped">
                    <thead>
                        <tr class="highlight">
                            <th scope="col">Unique Driver ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Phone</th>
                            <th scope="col">License</th>
                            <th scope="col">Photo</th>
                            <th scope="col">Actions</th>
                            <th scope="col">View profile</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($drivers as $driver)
                        <tr>
                            <th scope="row">{{ $driver->unique_driver_id }}</th>
                            <td>{{ $driver->user->name }}</td>
                            <td>{{ $driver->user->phone_number }}</td>
                            <td>{{ $driver->license_number }}</td>
                            <td>
                            @if ($driver->user->passport)
                                        <img src="{{ asset('storage/' . $driver->user->passport) }}" alt="Photo" width="200" class="rounded-circle border border-success" alt="Driver Photo">
                                    @else
                                        <img src="{{ asset('images/placeholder.png') }}" alt="Photo" width="200" class="rounded-circle border border-success" alt="Driver Photo">
                                    @endif
                            </td>
                           
                            {{-- <td><img src={{ $driver->user->passport }} alt="Photo" /></td> --}}
                            <td>
                            @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
                                <a href="{{ route('drivers.edit-driver', $driver->id) }}" class="action-btn text-decoration-none ">
                                    <i class="bi bi-pencil edit-icon"></i>
                                </a>
                                <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn" 
                                        onclick="return confirm('Are you sure you want to delete this Driver?')">
                                        <i class="bi bi-trash delete-icon"></i>
                                    </button>
                                </form>
                            @endif
                            </td>
                            <td> 
                                <a href="{{ route('drivers.drivers-profile', $driver->id) }}" class="action-btn" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
