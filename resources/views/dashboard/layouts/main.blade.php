<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>{{ 'E-Learning Ma\'had Aly - Dashboard' }}</title>

    <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="{{ asset('admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">


    <link href="{{ asset("admin/img/logo-ma'had-aly.png") }}" rel="icon">
    <link href="{{ asset("admin/img/logo-ma'had-aly.png") }}" rel="apple-touch-icon">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-papMNXxT3vv7wYKZKQwAJbmjw+1I3ZFxA5Mv14kxX5uWZWTQ8YIvCrZEkICkX3FqZUB0Z9mXQfHP53nIUsf2dQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />




    <style>
    .sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        width: 6.5rem;
        z-index: 100;
    }

    /*
        trix-toolbar [data-trix-button-group="file-tools"] {
            display: none
        }

*/

    th {
        text-align: center
    }

    .matkul-container {
        max-height: 300px;
        /* Sesuaikan tinggi maksimalnya */
        overflow-y: auto;
        overflow-x: hidden
            /* Aktifkan scroll jika kontennya banyak */
    }

    .matkul-container::-webkit-scrollbar {
        width: 5px;
    }

    .matkul-container::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 5px;
    }

    .matkul-container:hover::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.6);
    }

    article img {
        width: 100%;
        height: auto;
    }

    .heading-pertemuan {
        display: flex;
        justify-content: space-between;
        align-items: center;

    }

    @media (max-width: 800px) {
        .heading-pertemuan {
            display: flex;
            flex-direction: column;
            justify-content: start;
            align-items: flex-start;

        }

        .btn-tugas {
            flex-direction: column;
            justify-content: start;
            align-items: flex-start;
        }
    }

    .attachment__caption {
        display: none
    }

    #sidebarToggleTop {
        color: #4edf4e
    }

    #sidebarToggleTop:focus {
        box-shadow: none;
        outline: 4px solid #4edf4e65
    }

    .dropdown-item:focus {
        background-color: #1cc88a
    }



    .sidebar-brand-icon .icon-mahad-aly {
        width: 45px
    }

    .sidebar-title-web {
        display: flex;
        flex-direction: column;
        text-align: start;
        justify-content: center;
    }

    .sidebar-title-web h5 {
        margin: 0
    }

    .sidebar-title-web h6 {
        font-size: 13px;
        margin: 0
    }
    </style>



</head>

<body id="page-top">

    {{--  ini batas suci  --}}



    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        @include('dashboard.layouts.sidebar')
        <!-- Sidebar Admin -->
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('dashboard.layouts.topbar')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @yield('container')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; PMB Ma'had Aly</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->






    {{--  ini batas suci  --}}
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>







    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('admin/js/sb-admin-3.js') }}"></script>


    <!-- Page level plugins -->
    {{--  <script src="{{ asset('admin/vendor/chart.js/Chart.min.js') }}"></script> --}}

    <!-- Page level custom scripts -->
    {{--  <script src="{{ asset('admin/js/demo/chart-area-demo.js') }}"></script> --}}
    {{--  <script src="{{ asset('admin/js/demo/chart-pie-demo.js') }}"></script> --}}


    <!-- Page level plugins -->
    <script src="{{ asset('admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('admin/js/demo/datatables-demo.js') }}"></script>



    <script>
    $(document).ready(function() {
        $('#file').on('change', function() {
            const fileName = $(this).prop('files')[0].name;
            $(this).next('.custom-file-label').text(fileName);
        });
    });
    $(document).ready(function() {
        $('#image').on('change', function() {
            const fileName = $(this).prop('files')[0].name;
            $(this).next('.custom-file-label').text(fileName);
        });
    });
    </script>

</body>

</html>