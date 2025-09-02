<x-layouts.app title="Edit-Exco">
    <!-- main content -->
    <main class="content px-3 py-4">
        <div class="col-md-9 col-lg-10 p-4">
            <h4 class="mb-4">Edit Exco</h4>
            <div class="form-section">
                <form action="{{ route('excos.update', $exco->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" id="name" 
                                placeholder="Enter Name" value="{{ old('name', $exco->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" id="email" 
                                placeholder="Enter Email" value="{{ old('email', $exco->email) }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" id="username" 
                                placeholder="Choose Username" value="{{ old('username', $exco->username) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" class="form-control" id="phone" 
                                placeholder="Enter Mobile Number" value="{{ old('phone_number', $exco->phone_number) }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" name="gender" id="gender" required>
                                <option value="">--Select--</option>
                                <option value="Male" {{ old('gender', $exco->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $exco->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="passport" class="form-label">Upload Passport</label>
                        <input class="form-control" type="file" name="passport" id="passport" accept="image/*">

                        {{-- Show existing passport if available --}}
                        @if($exco->passport)
                            <p class="mt-2">Current Passport:</p>
                            <img src="{{ asset('storage/' . $exco->passport) }}" alt="Passport" width="100" class="img-thumbnail">
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="id_document" class="form-label">Upload ID</label>
                        <input class="form-control" type="file" name="id_document" id="id_document" accept="image/*">

                        {{-- Show existing ID if available --}}
                        @if($exco->id_document)
                            <p class="mt-2">Current ID:</p>
                            <img src="{{ asset('storage/' . $exco->id_document) }}" alt="ID Document" width="100" class="img-thumbnail">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-success">Update Exco</button>
                </form>
            </div>
        </div>
    </main>
</x-layouts.app>
