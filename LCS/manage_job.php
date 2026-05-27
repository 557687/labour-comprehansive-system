<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = 'Admin'; 
}

require_once 'connection.php';  
$jobs = [];       
try {
    $stmt = $pdo->query("SELECT * FROM push_job ORDER BY id DESC");
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}
$locations = array_unique(array_column($jobs, 'location'));
sort($locations);
?>   
<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8"> 
    <title>Manage Jobs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">

<div class="container my-4 p-4 bg-white rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary"><i class="fas fa-tasks me-2"></i>Manage Jobs</h2>
        <div><i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($_SESSION['user']) ?></div>
    </div>

    <!-- Filters -->
    <div class="row mb-3">
        <div class="col-md-6 mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" id="searchInput" class="form-control" placeholder="Search job type...">
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="input-group">
               <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                <select id="locationFilter" class="form-select">
                    <option value="">All jobs</option>
                    <?php foreach ($locations as $loc): ?>
                        <option><?= htmlspecialchars($loc) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-2 mb-2">
            <button id="resetFilters" class="btn btn-outline-secondary w-100"><i class="fas fa-sync me-1"></i>Reset</button>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table id="jobsTable" class="table table-bordered table-striped nowrap" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Job Type</th><th>Skills</th><th>No. People</th>
                    <th>Per Hour</th><th>Total Cost</th><th>Created At</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $i => $job): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($job['job_type']) ?></td>
                        <td><?= htmlspecialchars($job['skills']) ?></td>
                        <td><?= htmlspecialchars($job['no_of_people']) ?></td>
                        <td><?= number_format($job['per_hour_cost'],2) ?></td>
                        <td><?= number_format($job['total_cost_perhour'],2) ?></td>
                        <!-- <td><?= htmlspecialchars($job['otp']) ?></td> -->
                        <td><?= htmlspecialchars($job['created_at'] ?? 'N/A') ?></td>
                        <td>
                            <a href="employer/update_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>
                            <a href="delete_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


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

</body>
</html>
