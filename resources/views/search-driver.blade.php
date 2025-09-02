

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enforcer Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .logo {
            font-size: 3rem;
            font-weight: bold;
            color:  #004D40;
        }
        .search-box {
            max-width: 600px;
            width: 100%;
        }
        .shortcut-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background-color: #f1f3f4;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.8rem;
            transition: background-color 0.3s ease;
        }
        .shortcut-icon:hover {
            background-color: #e0e0e0;
        }
        .shortcut-label {
            font-size: 0.9rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>

      <!-- Logo -->
    <div class="logo mb-4">
        Search Driver
    </div>
    
@if(session('error'))
    <div class="alert alert-danger mx-auto text-center" style="max-width: 500px;">
        {{ session('error') }}
    </div>
@endif


     <!-- Search Bar -->
    <div class="search-box mb-5">
        <form action="{{ route('drivers.search') }}" method="GET" class="input-group">
            <input type="text" name="query" class="form-control form-control-lg" placeholder="Enter License No / Driver ID" required>
            <button type="submit" class="btn btn-success btn-lg">Check Status</button>
        </form>
    </div>

    <div class="text-center">
          <a href="{{ url()->previous() }}" 
            class="btn btn-outline-secondary" 
            style="background-color: #19762d; color:white;">
            Back
          </a>
      </div>

    <!-- Shortcut Icons -->
    {{-- <div class="d-flex gap-4 flex-wrap justify-content-center">
        <div>
            <div class="shortcut-icon"><i class="bi bi-qr-code-scan"></i></div>
            <div class="shortcut-label">Scan QR</div>
        </div>
        <div>
            <div class="shortcut-icon"><i class="bi bi-pencil-square"></i></div>
            <div class="shortcut-label">Manual Entry</div>
        </div>
        <div>
            <div class="shortcut-icon"><i class="bi bi-clock-history"></i></div>
            <div class="shortcut-label">History</div>
        </div>
    </div> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>

</body>
</html>