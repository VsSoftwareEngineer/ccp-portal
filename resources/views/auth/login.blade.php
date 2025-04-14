<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            background: url("{{ asset('assets/img/background_utama_image2.jpg') }}") no-repeat center center fixed;
            background-size: cover;
        }

        .bg-primary {
            --bs-bg-opacity: 1;
        }

        /* Container to push the footer down */
        .container-footer {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Ensure the container takes full height of the viewport */
            justify-content: space-between;
        }

        /* Footer Styling */
        footer {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
        }

        .content {
            flex-grow: 1;
            /* Ensures that the content area grows to take the available space */
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    @php
        include_once app_path('constants.php');
        $favicon = FAVICON;
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $favicon }}">
    <script>
        // Hide the error alert after 10 seconds (10,000 ms)
        setTimeout(function() {
            var errorAlert = document.getElementById('error-alert');
            if (errorAlert) {
                errorAlert.style.display = 'none';
            }

            var statusAlert = document.getElementById('status-alert');
            if (statusAlert) {
                statusAlert.style.display = 'none';
            }
        }, 5000); // 10000 milliseconds = 5 seconds
    </script>
    @livewireStyles
</head>

<body class="bg-primary">

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="status-alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" id="error-alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- Page Wrapper -->
    <div class="container-footer">
        <div class="content">
            <livewire:auth.login />
            @livewireScripts
        </div>
        <!-- Footer -->
        <footer>
            <p>&copy; {{ Date::now()->format('Y') }} - Sistem Pengurusan CityCarPark (CCP). Develop by <a href="https://www.linkedin.com/in/muhammad-nafiz-mansor/" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: whitesmoke;"><b><em>Nafiz Mansor</em></b></a></p>
        </footer>
    </div>
</body>

</html>
