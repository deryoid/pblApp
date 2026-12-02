<!DOCTYPE html>
<html lang="en">

<x-head/>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <x-sidebar/>
        <!-- End of Sidebar -->

        <div id="sidebarBackdrop" class="sidebar-mobile-backdrop d-md-none"></div>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <x-topbar/>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                @yield('content')
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <x-footer/>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin ingin keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Keluar" di bawah jika Anda siap mengakhiri sesi saat ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <x-scripts/>
    @stack('scripts')
    @include('sweetalert::alert')

    <!-- Modal Stacking Context & Backdrop Safety -->
    <script>
        $(document).ready(function() {
            // Move static modals directly under <body> on page load so CSS transitions aren't disrupted mid-show
            $('.modal').each(function() {
                const $modal = $(this);
                if (!$modal.parent().is('body') && !$modal.closest('form').length) {
                    $modal.appendTo('body');
                }
            });

            $(document).on('show.bs.modal', '.modal', function() {
                const $modal = $(this);
                if (!$modal.parent().is('body') && !$modal.closest('form').length) {
                    $modal.appendTo('body');
                }
                // Close mobile sidebar drawer if open when modal opens
                $('body').removeClass('sidebar-mobile-show');
            });

            $(document).on('hidden.bs.modal', '.modal', function() {
                if ($('.modal.show').length === 0) {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('padding-right', '');
                }
            });
        });
    </script>

    <!-- Mobile Sidebar Backdrop Auto-Close & Toggle Handling -->
    <script>
        $(document).ready(function() {
            $('#sidebarToggleTop').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('body').toggleClass('sidebar-mobile-show');
            });

            $('#sidebarBackdrop').on('click', function() {
                $('body').removeClass('sidebar-mobile-show');
                $('body').removeClass('sidebar-toggled');
                $('#accordionSidebar').removeClass('toggled');
            });

            $(document).on('click', function(e) {
                if (window.innerWidth < 768 && $('body').hasClass('sidebar-mobile-show')) {
                    const sidebar = document.getElementById('accordionSidebar');
                    const toggleBtn = document.getElementById('sidebarToggleTop');
                    if (sidebar && !sidebar.contains(e.target) && toggleBtn && !toggleBtn.contains(e.target)) {
                        $('body').removeClass('sidebar-mobile-show');
                    }
                }
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('body').hasClass('sidebar-mobile-show')) {
                    $('body').removeClass('sidebar-mobile-show');
                }
            });
        });
    </script>

    <!-- Auto Logout Script (1 Jam / 60 Menit) -->
    <script>
        (function() {
            let inactivityTime = function() {
                let time;
                // 60 menit = 3600000 ms
                const maxInactivity = 3600000; 

                // Reset timer setiap ada aktivitas
                window.addEventListener('load', resetTimer);
                document.addEventListener('mousemove', resetTimer, { passive: true });
                document.addEventListener('keydown', resetTimer);
                document.addEventListener('click', resetTimer);
                document.addEventListener('scroll', resetTimer, { passive: true });

                function logout() {
                    // Tampilkan pesan atau langsung submit form logout
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("logout") }}';
                    
                    let csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = '{{ csrf_token() }}';
                    
                    form.appendChild(csrf);
                    document.body.appendChild(form);
                    form.submit();
                }

                function resetTimer() {
                    clearTimeout(time);
                    time = setTimeout(logout, maxInactivity);
                }
            };
            inactivityTime();
        })();
    </script>
</body>

</html>
