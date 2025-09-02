<x-layouts.app title="Manage-User">
    <!-- main content -->
    <main class="content  px-3 py-4" >
      <div class="col-md-9 col-lg-10 p-4">
        <h4 class="mb-4">Create New User</h4>

        {{-- Alert component --}}
        <x-alert />
        <div class="form-section">
         <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" id="name" 
                          placeholder="Enter Name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" 
                          placeholder="Enter Email" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" id="username" 
                          placeholder="Choose Username" value="{{ old('username') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control" id="phone" 
                          placeholder="Enter Mobile Number" value="{{ old('phone') }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" name="gender" id="gender" required>
                        <option value="">--Select--</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" name="role" id="role" required>
                        <option value="">--Select--</option>

                        {{-- Only show this option if logged-in user is superadmin --}}
                        @if(auth()->user()->role === 'superadmin')
                            <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                        @endif

                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>

                </div>
            </div>

            <div class="mb-4">
                <label for="passport" class="form-label">Upload Passport</label>
                <input class="form-control" type="file" name="passport" id="passport" accept="image/*">
            </div>

            <div class="mb-4">
                <label for="id_document" class="form-label">Upload ID</label>
                <input class="form-control" type="file" name="id_document" id="id_document" accept="image/*">
            </div>

            <button type="submit" class="btn btn-success">Create User</button>
        </form>


        </div>
      </div>
    </main>
</x-layouts.app>
