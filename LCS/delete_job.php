<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $job_id = intval($_GET['id']);

        try {
            
            $stmt = $pdo->prepare("DELETE FROM push_job WHERE id = ?");
            $stmt->execute([$job_id]);

            if ($stmt->rowCount() > 0) {
                echo "✅ Job deleted successfully.";
            } else {
                echo "❌ Job not found or already deleted.";
            }
        } catch (PDOException $e) {
            echo "❌ Error deleting job: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "❌ Invalid job ID.";
    }
} else {
    echo "❌ Invalid request method.";
}
?>
