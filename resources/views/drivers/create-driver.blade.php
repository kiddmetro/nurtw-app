<x-layouts.app title="Create Driver">
    <!-- main content -->
    <main class="content  px-3 py-4" >
                <div class="col-md-9 col-lg-10 p-4">
                <h4 class="mb-4">Register Driver</h4>
                  <div class="form-section">
       <form action="{{ route('drivers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" id="name" placeholder="Enter Driver Name">
                </div>
            <div class="col-md-6">
                    <label for="license" class="form-label">License Number</label>
                    <input type="text" name="license_number" class="form-control" id="license" placeholder="Enter License Plate Number" required />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nin" class="form-label">NIN</label>
                    <input type="text" name="nin" class="form-control" id="nin" placeholder="Enter Nin" required />
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control" id="phone" placeholder="Enter Mobile Number">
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
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="state" class="form-label">State</label>
                    <select class="form-select" id="state" name="state" required>
                        <option value="">-- Select State --</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Nasarawa">Nasarawa</option>
                        <option value="Kano">Kano</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="lga" class="form-label">LGA</label>
                    <select class="form-select" id="lga" name="lga" required>
                        <option value="">-- Select LGA --</option>
                        <option value="Wuse">Wuse</option>
                        <option value="Garki">Garki</option>
                        <option value="Karu">Karu</option>
                        <option value="Lokoja">Lokoja</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="park" class="form-label">Park</label>
                <input type="text" class="form-control" name="park" placeholder="Enter park" required />
                </div>
                <div class="col-md-6">
                    <label for="chapter" class="form-label">Chapter</label>
                    <input type="text" name="chapter" class="form-control" id="chapter" placeholder="Enter Chapter">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="car_brand" class="form-label">Car Brand</label>
                <input type="text" class="form-control" name="car_brand" placeholder="Car Brand" required />
                </div>
                <div class="col-md-6">
                    <label for="car_make" class="form-label">Car Make</label>
                    <input type="text" name="car_make" class="form-control" placeholder="Car Make">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="car_type" class="form-label">Car Type</label>
                <input type="text" class="form-control" name="car_type" placeholder="Car Type" required />
                </div>
                <div class="col-md-6">
                    <label for="car)year" class="form-label">Car Year</label>
                    <input type="number" name="car_year" class="form-control" placeholder="Car Year">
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



            <button type="submit" class="btn btn-success">Register Driver</button>
        </form>
      </div>
                </div>
             </main>

</x-layouts.app>
