<x-layouts.app title="Edit Agent">
    <!-- main content -->
    <main class="content px-3 py-4">
      <div class="col-md-9 col-lg-10 p-4">
        <h4 class="mb-4">Edit Agent</h4>
        <div class="form-section">
          <form action="{{ route('agents.update', $agent->user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Spoof PUT method --}}

            <div class="row mb-3">
              <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="name" 
                       value="{{ old('name', $agent->user->name) }}" required>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" 
                       value="{{ old('email', $agent->user->email) }}" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" id="username" 
                       value="{{ old('username', $agent->user->username) }}" required>
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone_number" class="form-control" id="phone" 
                       value="{{ old('phone_number', $agent->user->phone_number) }}" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-select" name="gender" id="gender" required>
                  <option value="">--Select--</option>
                  <option value="Male" {{ old('gender', $agent->user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ old('gender', $agent->user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
              </div>

              <div class="col-md-6">
                <label for="state" class="form-label">State</label>
                <input type="text" name="state" class="form-control" id="state" 
                       value="{{ old('state', $agent->state) }}" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label for="lga" class="form-label">LGA</label>
                <input type="text" name="lga" class="form-control" id="lga" 
                       value="{{ old('lga', $agent->lga) }}" required>
              </div>
              <div class="col-md-6">
                <label for="chapter" class="form-label">Chapter</label>
                <input type="text" name="chapter" class="form-control" id="chapter" 
                       value="{{ old('chapter', $agent->chapter) }}" required>
              </div>
            </div>
<div class="mb-4">
  <label for="passport" class="form-label">Upload Passport</label>
  <input class="form-control" type="file" name="passport" id="passport" accept="image/*">
  @if($agent->user && $agent->user->passport)
    <p class="mt-2">Current Passport:</p>
    <img src="{{ asset('storage/' . $agent->user->passport) }}" alt="Passport" width="100">
  @endif
</div>

<div class="mb-4">
  <label for="id_document" class="form-label">Upload ID</label>
  <input class="form-control" type="file" name="id_document" id="id_document" accept="image/*">
  @if($agent->user && $agent->user->id_document)
    <p class="mt-2">Current ID:</p>
    <img src="{{ asset('storage/' . $agent->user->id_document) }}" alt="ID Document" width="100">
  @endif
</div>


            <button type="submit" class="btn btn-success">Update Agent</button>
          </form>
        </div>
      </div>
    </main>
</x-layouts.app>
