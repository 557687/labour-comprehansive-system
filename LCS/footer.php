
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<footer class="bg-dark text-white py-4 mt-auto">
    <div class="container text-center text-md-start">
        <div class="row align-items-center">
            
            <div class="col-md-6 mb-3 mb-md-0 text-center text-md-start">
                <p class="mb-0">&copy; 2025 <strong>LCS</strong>. All rights reserved.</p>
            </div>

            
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="text-white text-decoration-underline mx-2">Privacy Policy</a>
                <a href="#" class="text-white text-decoration-underline mx-2">Contact Us</a>
                <a href="#" class="text-white text-decoration-underline mx-2">Feq</a>
            </div>
        </div>
    </div>
</footer>
<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function() {
    var table = $('#jobsTable').DataTable({
        responsive: true,
        columnDefs: [{ orderable: false, targets: -1 }] 
    });

    $('#searchInput').on('keyup', function(){
        table.search(this.value).draw();
    });

    $('#locationFilter').on('change', function(){
        var val = this.value;
        table.column(1).search(val).draw();
    });

    $('#resetFilters').on('click', function(){
        $('#searchInput,#locationFilter').val('');
        table.search('').columns().search('').draw();
    });
});
</script>