<x-layouts.app title="Edit Driver">
    <main class="content px-3 py-4">
        <div class="col-md-9 col-lg-10 p-4">
            <h4 class="mb-4">Edit Driver</h4>

            <x-alert />

            <form action="{{ route('drivers.update', $driver->id) }}" method="POST" enctype="multipart/form-data" class="form-section">
                @csrf
                @method('PUT')

                {{-- USER FIELDS --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $driver->user->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control"
                               value="{{ old('phone_number', $driver->user->phone_number) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">--Select--</option>
                            <option value="Male"   {{ old('gender', $driver->user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $driver->user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>

                {{-- DRIVER FIELDS --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">NIN</label>
                        <input type="text" name="nin" class="form-control"
                               value="{{ old('nin', $driver->nin) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">License Number</label>
                        <input type="text" name="license_number" class="form-control"
                               value="{{ old('license_number', $driver->license_number) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" value="{{ old('state', $driver->state) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">LGA</label>
                        <input type="text" name="lga" class="form-control" value="{{ old('lga', $driver->lga) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Park</label>
                        <input type="text" name="park" class="form-control" value="{{ old('park', $driver->park) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Chapter</label>
                        <input type="text" name="chapter" class="form-control" value="{{ old('chapter', $driver->chapter) }}">
                    </div>
                </div>

                <div class="row mb-3">
                     <div class="col-md-3">
                        <label class="form-label">Car Brand</label>
                        <input type="text" name="car_brand" class="form-control" value="{{ old('car_brand', $driver->car_brand) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Car Make</label>
                        <input type="text" name="car_make" class="form-control" value="{{ old('car_make', $driver->car_make) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Car Type</label>
                        <input type="text" name="car_type" class="form-control" value="{{ old('car_type', $driver->car_type) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Car Year</label>
                        <input type="text" name="car_year" class="form-control" value="{{ old('car_year', $driver->car_year) }}">
                    </div>
                   
                </div>

                {{-- FILES (USER) --}}
                <div class="mb-4">
                    <label class="form-label">Upload Passport</label>
                    <input type="file" name="passport" class="form-control" accept="image/*">
                    @if($driver->user->passport)
                        <p class="mt-2">Current Passport:</p>
                        <img src="{{ asset('storage/'.$driver->user->passport) }}" alt="Passport" width="120">
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">Upload ID</label>
                    <input type="file" name="id_document" class="form-control" accept="image/*,.pdf">
                    @if($driver->user->id_document)
                        <p class="mt-2">Current ID:</p>
                        @php
                            $ext = pathinfo($driver->user->id_document, PATHINFO_EXTENSION);
                        @endphp
                        @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                            <img src="{{ asset('storage/'.$driver->user->id_document) }}" alt="ID Document" width="120">
                        @else
                            <a href="{{ asset('storage/'.$driver->user->id_document) }}" target="_blank">View current ID document</a>
                        @endif
                    @endif
                </div>

                <button type="submit" class="btn btn-success">Update Driver</button>
            </form>
        </div>
    </main>
</x-layouts.app>
