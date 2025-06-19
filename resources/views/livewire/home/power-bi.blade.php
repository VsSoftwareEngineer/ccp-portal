<div id="layoutSidenav">

    <!-- Include the Sidebar -->
    @include('layouts.side-nav')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="pt-4">Power BI</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Analysis Data</li>
                </ol>

                <div class="ratio ratio-16x9">
                    <iframe title="Hisvista Kuantan"
                        src="https://app.powerbi.com/view?r=eyJrIjoiZGViNDU0NjItOWNjMy00YTg1LTlkM2ItYzgxNDE2NTIzZmI0IiwidCI6ImUwYWJhMzE2LTg2ZDQtNDM5Mi05ZGZiLTA0OWU1NGRhOThkYyIsImMiOjEwfQ%3D%3D&filterPaneEnabled=false&navContentPaneEnabled=false&toolbarVisible=false"
                        frameborder="0" allowFullScreen="true"></iframe>
                </div>

                <br>
            </div>
        </main>

        @include('layouts.footer')

    </div>
</div>