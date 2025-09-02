<x-layouts.app :title="$driver->user->name . ' - Profile'">
<div class="container mt-5">
  <div class="card shadow-lg rounded-4">
 
    <div class="card-header text-black rounded-top-4"style="background-color:#A5D6A7;">
      <h4 class="mb-0">Driver Profile</h4>
    </div>

    <div class="card-body p-4">
      <div class="row">
        <div class="col-md-4 text-center mb-3">
        <td>
    @if ($driver->user->passport)
        <img src="{{ asset('storage/' . $driver->user->passport) }}" 
             alt="Driver Photo" 
             width="200" 
             class="border border-success img-thumbnail">
    @else
        <img src="{{ asset('images/placeholder.png') }}" 
             alt="Driver Photo" 
             width="200" 
             class="border border-success img-thumbnail">
    @endif
</td>

          {{-- <img src={{ $driver->user->id_document }} class="rounded-circle border border-success" alt="Driver Photo"> --}}
          <h5 class="mt-3">{{ $driver->user->name }}</h5>
          <p class="text-muted mb-1">Driver ID: <strong>{{ $driver->unique_driver_id }}</strong></p>
          <p class="text-muted">Personal Account No: <strong>{{ $driver->account->account_number}}</strong></p>
          <p class="text-muted">Bank Name: <strong>{{ $driver->account->bank_name}}</strong></p>
          <button class="btn btn-outline-secondary"style=" background-color: #19762d; color:white;">View Payments</button>
        </div>

        <div class="col-md-8">
          <div class="row mb-3">
            <div class="col-sm-6">
              <label class="fw-bold">License Number:</label>
              <p>{{ $driver->license_number }}</p>
            </div>
            <div class="col-sm-6">
              <label class="fw-bold">Phone Number:</label>
              <p>{{ $driver->user->phone_number }}</p>
            </div>
          </div>

          <div class="row mb-3">
             <div class="col-sm-6">
              <label class="fw-bold">Gender:</label>
              <p>{{ $driver->user->gender }}</p>
            </div>

            <div class="col-sm-6">
              <label class="fw-bold">Car Brand / Make / Type:</label>
              <p>{{ $driver->car_brand }} {{ $driver->car_make }} {{ $driver->car_year }}</p>
            </div>

          </div>
           <div class="row mb-3">
            <div class="col-sm-6">
              <label class="fw-bold">Car Type:</label>
              <p>{{ $driver->car_type }}</p>
            </div>
             <div class="col-sm-6">
              <label class="fw-bold">State:</label>
              <p>{{ $driver->state }}</p>
            </div>
          </div>

           <div class="row mb-3">
            <div class="col-sm-6">
              <label class="fw-bold">LGA:</label>
              <p>{{ $driver->lga }}</p>
            </div>
            <div class="col-sm-6">
              <label class="fw-bold">Chapter:</label>
              <p>{{ $driver->chapter }}</p>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-sm-6">
              <label class="fw-bold">Park:</label>
              <p>{{ $driver->park }}</p>
            </div>
            <div class="col-sm-6">
              <label class="fw-bold">Registered By:</label>
              <p>{{ $driver->agent->name ?? 'N/A' }}</p>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-sm-6">
              <label class="fw-bold">Date Registered:</label>
              <p>{{ $driver->created_at->format('d M, Y') }}</p>
            </div>

            <div class="col-sm-6">
              <label class="fw-bold">Status:</label>
              <span class="badge bg-success">Active</span>
            </div>
          </div>

           <div class="row mb-3">
           <div class="col-sm-6">
              <label class="fw-bold">Last Payment Date:</label>
              <p>2025-07-28</p>
            </div>
          </div>
        </div>
      </div>

      <hr>
     <div class="text-center">
          <a href="{{ url()->previous() }}" 
            class="btn btn-outline-secondary" 
            style="background-color: #19762d; color:white;">
            Back
          </a>
      </div>

    </div>
  </div>
</div>
</x-layouts.app>
