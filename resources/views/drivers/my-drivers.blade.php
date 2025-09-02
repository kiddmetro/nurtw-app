<x-layouts.app title="My-Drivers">
     <div class="container-fluid">
        <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold fs-4 mb-3">All Drivers</h3>
        <a href="{{ route('drivers.create-driver') }}" class="btn" style="background-color: #19762d; color:white;">
            Register Driver
        </a>
        </div>

        <!-- rows filter-->
        
        <!-- table starts here -->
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
