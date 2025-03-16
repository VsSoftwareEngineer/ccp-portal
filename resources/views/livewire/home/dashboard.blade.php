<div id="layoutSidenav">

    <!-- Include the Sidebar -->
    @include('layouts.side-nav')

    <style>
        .card-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding-top: 50px;
            flex-wrap: wrap;
            /* Ensures responsiveness */
        }

        .card {
            background-color: whitesmoke;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            width: 350px;
            text-align: center;
            border-radius: 10px;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            height: 250px;
            /* Reduced height for better aspect ratio */
            object-fit: cover;
        }

        .container-card {
            padding: 16px;
        }

        .btn-custom {
            border-radius: 12px;
            margin-top: 5px;
            padding: 8px 16px;
        }
    </style>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <div class="text-center" style="padding-top: 7%;">
                    <h2>Selamat Datang ke <b>Sistem Pengurusan APP CityCarPark (CCP)</b></h2>

                    <div class="card-container">
                        <div class="card">
                            <img src="{{ asset('assets/img/traffic_management.jpg') }}" alt="Traffic Management System">
                            <div class="container-card">
                                <h6><b>Traffic Management</b></h6>
                                <a class="btn btn-outline-secondary btn-custom" href="https://traffic-management.vista-summerose.com"
                                    target="_blank">Buka</a>
                            </div>
                        </div>

                        <div class="card">
                            <img src="{{ asset('assets/img/call_center_ccp.jpg') }}" alt="Enterprise Resource Planning">
                            <div class="container-card">
                                <h6><b>Perancangan Sumber Perusahaan</b></h6>
                                <a class="btn btn-outline-secondary btn-custom" href="#" target="_blank">Buka</a>
                            </div>
                        </div>

                        <div class="card">
                            <img src="{{ asset('assets/img/call_center_image.jpg') }}" alt="Handheld Manager MBK">
                            <div class="container-card">
                                <h6><b>Pengurusan CityCarPark (CCP)</b></h6>
                                <a class="btn btn-outline-secondary btn-custom" href="https://mbk-myenforcement.vista-summerose.com/"
                                    target="_blank">Buka</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <br>

        @include('layouts.footer')

    </div>
</div>
