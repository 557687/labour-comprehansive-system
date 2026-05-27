<?php
require_once 'connection.php';

$success = "";
$errors = [];
   
$job_id = isset($_GET['id']) ? intval($_GET['id']) : intval($_POST['job_id'] ?? 0);

$job_type = $skills = $num_people = $per_hour_cost = $otp = "";
$total_cost_perhour = 0;

if ($job_id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("SELECT job_type, skills, no_of_people, per_hour_cost FROM push_job WHERE id = ?");
        $stmt->execute([$job_id]);
        $job = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($job) {
            $job_type = $job['job_type'];
            $skills = $job['skills'];
            $num_people = $job['no_of_people'];
            $per_hour_cost = $job['per_hour_cost'];
            $total_cost_perhour = $num_people * $per_hour_cost;
        } else {
            $errors[] = "❌ Job not found.";
        }
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}

   
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_type = trim($_POST['job_type'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $num_people = trim($_POST['num_people'] ?? '');
    $per_hour_cost = trim($_POST['per_hour_cost'] ?? '');
    $otp = trim($_POST['otp'] ?? '');

    
    if ($job_id <= 0) $errors[] = "Invalid Job ID.";
    if (empty($job_type)) $errors[] = "Job type is required.";
    if (empty($skills)) $errors[] = "Skills are required.";
    if (!is_numeric($num_people) || intval($num_people) < 1) $errors[] = "Number of people must be at least 1.";
    if (!is_numeric($per_hour_cost) || floatval($per_hour_cost) < 0) $errors[] = "Per hour cost must be valid.";
    if (empty($otp)) {
        $errors[] = "OTP is required.";
    } elseif ($otp !== "123456") { 
        $errors[] = "Invalid OTP.";
    }

    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE push_job 
                SET job_type = :job_type,
                    skills = :skills,
                    no_of_people = :num_people,
                    per_hour_cost = :per_hour_cost
                WHERE id = :id
            ");
            $stmt->execute([
                ':job_type' => $job_type,
                ':skills' => $skills,
                ':num_people' => intval($num_people),
                ':per_hour_cost' => floatval($per_hour_cost),
                ':id' => $job_id
            ]);

            $total_cost_perhour = floatval($num_people) * floatval($per_hour_cost);
            $success = "✅ Job updated successfully!";

        
            header("Location: update_job.php?id=$job_id&success=1");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Job</title>   
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-title {
            color: #2d6cdf;
            text-align: center;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h4 class="form-title">✏️ Update Job</h4>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif (!empty($_GET['success'])): ?>
        <div class="alert alert-success">
            ✅ Job updated successfully!
        </div>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="job_id" value="<?= htmlspecialchars($job_id) ?>">

        <div class="mb-3">
            <label for="job_type" class="form-label">Job Type</label>
            <input type="text" class="form-control" id="job_type" name="job_type" required
                   value="<?= htmlspecialchars($job_type) ?>">
        </div>

        <div class="mb-3">
            <label for="skills" class="form-label">Skills Required</label>
            <input type="text" class="form-control" id="skills" name="skills" required
                   value="<?= htmlspecialchars($skills) ?>">
        </div>

        <div class="mb-3">
            <label for="num_people" class="form-label">Number of People</label>
            <input type="number" class="form-control" id="num_people" name="num_people" min="1" required
                   value="<?= htmlspecialchars($num_people) ?>">
        </div>

        <div class="mb-3">
            <label for="per_hour_cost" class="form-label">Per Hour Cost</label>
            <input type="number" class="form-control" id="per_hour_cost" name="per_hour_cost" min="0" step="0.01" required
                   value="<?= htmlspecialchars($per_hour_cost) ?>">
        </div>

        <div class="mb-3">
            <label for="total_cost_perhour" class="form-label">Total Cost per Hour</label>
            <input type="text" class="form-control" id="total_cost_perhour" readonly
                   value="<?= htmlspecialchars(number_format($total_cost_perhour, 2)) ?>">
        </div>

        <div class="mb-3">
            <label for="otp" class="form-label">OTP</label>
            <input type="password" class="form-control" id="otp" name="otp" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Job</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const numPeopleInput = document.getElementById('num_people');
    const perHourCostInput = document.getElementById('per_hour_cost');
    const totalCostInput = document.getElementById('total_cost_perhour');

    function calculateTotalCost() {
        const people = parseFloat(numPeopleInput.value) || 0;
        const cost = parseFloat(perHourCostInput.value) || 0;
        const total = people * cost;
        totalCostInput.value = total.toFixed(2);
    }

    numPeopleInput.addEventListener('input', calculateTotalCost);
    perHourCostInput.addEventListener('input', calculateTotalCost);
});
</script>

</body>
</html>
