<!DOCTYPE html>
<html lang="en">
<head>
    <title>Laravel 12 How to Install SweetAlert2 With Vite - ItStuffSolutiotions</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 5.3.8 CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="container">
    <div class="card mt-5 shadow-lg border-0">
        <h3 class="card-header p-3 bg-primary text-white">
            Laravel 12 How to Install SweetAlert2 With Vite - ItStuffSolutiotions
        </h3>
      <div class="container mt-5">
        <h1 class="mb-4">Laravel 12 How to Install SweetAlert2 With Vite</h1>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <button class="btn btn-success w-50" id="success-btn">Success Alert</button>
            </div>
            <div class="col-md-4 mb-3">
                <button class="btn btn-danger w-50" id="error-btn">Error Alert</button>
            </div>
            <div class="col-md-4 mb-3">
                <button class="btn btn-warning w-50" id="confirm-btn">Confirm Dialog</button>
            </div>
        </div>
    </div>
    </div>
</div>
  

 <script type="module">

    // Success Alert
        $('#success-btn').on('click', function() {
            Swal.fire({
                title: 'Success!',
                text: 'Your action was completed successfully.',
                icon: 'success',
                confirmButtonText: 'Awesome!'
            });
        });
        
        // Error Alert
        $('#error-btn').on('click', function() {
            Swal.fire({
                title: 'Error!',
                text: 'Something went wrong. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
        
        // Confirm Dialog
        $('#confirm-btn').on('click', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Deleted!',
                        'Your file has been deleted.',
                        'success'
                    );
                }
            });
        });
    </script>
</body>
</html>