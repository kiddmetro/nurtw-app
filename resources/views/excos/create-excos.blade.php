<x-layouts.app title="Create Exco">
<main class="content px-3 py-4">
    <div class="col-md-9 col-lg-10 p-4">
        <h4 class="mb-4">Create New Exco</h4>
        <div class="form-section">
            <form action="{{ route('excos.store-excos') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter Name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" id="username" placeholder="Choose Username" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" id="phone_number" placeholder="Enter Mobile Number">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" class="form-select" id="gender" required>
                            <option value="Male" selected>Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="passport" class="form-label">Upload Passport</label>
                    <input class="form-control" type="file" name="passport" id="passport" accept="image/*">
                </div>
                <div class="mb-4">
                    <label for="id_document" class="form-label">Upload ID</label>
                    <input class="form-control" type="file" name="id_document" id="id_document" accept=".pdf,.jpg,.jpeg,.png">
                </div>

                <button type="submit" class="btn btn-success">Create Exco</button>
            </form>
        </div>
    </div>
</main>
</x-layouts.app>
