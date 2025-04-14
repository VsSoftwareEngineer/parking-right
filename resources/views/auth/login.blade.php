<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Login - Traffic Management</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <style>
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            background: url("{{ asset('assets/images/background_utama_image2.jpg') }}") no-repeat center center fixed;
            background-size: cover;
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
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    @livewireStyles
</head>

<body class="bg-primary">
    <!-- Page Wrapper -->
    <div class="container-footer">
        <div class="content">
            <!-- Your login form or page content here -->
            <livewire:auth.login>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
                </script>
                <script src="js/scripts.js"></script>
                @livewireScripts
        </div>

        <!-- Footer -->
        <footer>
            <p>&copy; {{ Date::now()->format('Y') }} - Sistem Pengurusan Parkir CityCarPark (CCP). Develop by <a
                    style="text-decoration: none; color: white;" href="http://www.linkedin.com/in/muhammad-nafiz-mansor"
                    target="_blank" rel="noopener noreferrer"><b><em>Nafiz
                            Mansor</em></b></a></p>
        </footer>
    </div>
</body>

</html>
