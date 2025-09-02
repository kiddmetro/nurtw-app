<x-layouts.app title="Create Driver">
    <!-- main content -->
    <main class="content  px-3 py-4" >
                <div class="col-md-9 col-lg-10 p-4">
                <h4 class="mb-4">Change Password</h4>
                  <div class="form-section">
                    <form action="{{ route('update-password') }}" method="POST">
        @csrf

            {{-- <div class="row mb-3"> --}}
                <div class="col-md-6">
                    <label for="passoword" class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" id="password" 
                          placeholder="New Password" required>
                </div>
                <div class="col-md-6 mt-4">
                    <label for="new_password_confirmation" class="form-label">Confirm New  Password</label>
                    <input type="password" name="new_password_confirmation" class="form-control"  
                    placeholder="Confirm New Password"required>
                </div>
            {{-- </div> --}}

            <button type="submit" class=" mt-3 btn btn-success">Change Password</button>
    </form>
                </div>
             </main>

</x-layouts.app>
