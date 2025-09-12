<x-layouts.app title="Create Agent">
    <!-- main content -->
    <main class="content  px-3 py-4" >
      <div class="col-md-9 col-lg-10 p-4">
        <h4 class="mb-4">Create New Agent</h4>
        <div class="form-section">
         <form action="{{ route('agents.store-agent') }}" method="POST" enctype="multipart/form-data">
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
                    <label for="state" class="form-label">State</label>
                    <select class="form-select" id="state" name="state" required>
                        <option value="">-- Select State --</option>
                         <option value="Lagos" {{ old('state') == 'Lagos' ? 'selected' : '' }}>Lagos</option>
                         <option value="Abuja" {{ old('state') == 'Abuja' ? 'selected' : '' }}>Abuja</option>
                         <option value="Nasarawa" {{ old('state') == 'Nasarawa' ? 'selected' : '' }}>Nasarawa</option>
                         <option value="Port Harcout" {{ old('state') == 'Port Harcout' ? 'selected' : '' }}>Port Harcout</option>
                         <option value="Kano" {{ old('state') == 'Kano' ? 'selected' : '' }}>Kano</option>
                    </select>
                </div>
                
            </div>

            <div class="row mb-3">
               

               
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="lga" class="form-label">LGA</label>
                    <select class="form-select" id="lga" name="lga" required>
                        <option value="">-- Select LGA --</option>
                         <option value="Wuse" {{ old('state') == 'Wuse' ? 'selected' : '' }}>Wuse</option>
                         <option value="Garki" {{ old('state') == 'Garki' ? 'selected' : '' }}>Garki</option>
                         <option value="Karu" {{ old('state') == 'Karu' ? 'selected' : '' }}>Karu</option>
                         <option value="Lokoja" {{ old('state') == 'Lokoja' ? 'selected' : '' }}>Lokoja</option>
                         <option value="Auta" {{ old('state') == 'Auta' ? 'selected' : '' }}>Auta</option>
                    </select>
                </div>

                 <div class="col-md-6">
                    <label for="chapter" class="form-label">Chapter</label>
                    <input type="text" name="chapter" class="form-control" id="chapter" 
                    placeholder="chapter" value="{{ old('chapter') }}" required>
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

            <button type="submit" class="btn btn-success">Create Agent</button>
        </form>


        </div>
      </div>
    </main>
</x-layouts.app>
