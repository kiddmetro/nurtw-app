<x-layouts.app title="View Profile">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-5">

                    {{-- Avatar --}}
                    <div class="mb-4">
                         @if ($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Photo" width="200" class="rounded-circle border border-success" alt="Driver Photo">
                                    @else
                                        <img src="{{ asset('images/default-avatar.png') }}" alt="Photo" width="200" class="rounded-circle border border-success" alt="Driver Photo">
                                    @endif
                        {{-- <img src="{{ $user->avatar ?? asset('images/default-avatar.png') }}" 
                             class="rounded-circle shadow" 
                             alt="Avatar" width="120" height="120"> --}}
                    </div>

                    {{-- Name & Username --}}
                    <h3 class="fw-bold mb-0">{{ $user->name }}</h3>
                    <p class="text-muted mb-4">{{ $user->username }}</p>

                    {{-- Info Grid --}}
                    <div class="row text-start g-3">

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small">Phone</span>
                                <h6 class="fw-semibold mb-0">{{ $user->phone_number ?? 'Not provided' }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small">Email</span>
                                <h6 class="fw-semibold mb-0">{{ $user->email ?? 'Not provided' }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small">Gender</span>
                                <h6 class="fw-semibold mb-0">{{ ucfirst($user->gender ?? 'Not specified') }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small">Role</span>
                                <h6 class="fw-semibold mb-0">{{ ucfirst($user->role) }}</h6>
                            </div>
                        </div>
                    </div>

                    
                </div>
            </div>

        </div>
    </div>
</div>
</x-layouts.app>
