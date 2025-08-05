    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    <footer class="bg-white py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-left">
                    <p class="text-muted mb-0">
                        &copy; <?php echo date('Y'); ?> E-Arsip. All rights reserved.
                    </p>
                </div>
                <div class="col-lg-6 text-center text-lg-right">
                    <p class="text-muted mb-0">
                        Developed by Meisy Cantika Arista | 062230801676
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap Bundle with Popper -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables -->
    <script src="assets/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/dataTables.responsive.min.js"></script>
    <script src="assets/js/responsive.bootstrap4.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Enable tooltips
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        // Enable popovers
        $(function () {
            $('[data-toggle="popover"]').popover();
        });

        // Auto-hide alerts after 5 seconds
        $(document).ready(function() {
            // Initialize DataTables if table exists
            if ($.fn.DataTable.isDataTable('#dataTable')) {
                $('#dataTable').DataTable().destroy();
            }
            if ($('#dataTable').length) {
                $('#dataTable').DataTable({
                    responsive: true,
                    language: {
                        url: 'assets/js/dataTables.indonesian.json'
                    }
                });
            }

            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });

        // Confirm delete actions
        $('.delete-confirm').on('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>