<?php
include "../include/header.php";
include "../include/nav.php";

$db = new SQLite3("../data/observation.db");
$observations = null;

$stmt = $db->prepare("
    SELECT id, created_at, source_file, best_snr
    FROM observations
");
$result = $stmt->execute();
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $observations[] = $row;
}
?>
<div class="container">
<div class="card shadow mb-4">
    <div class="card-header">
        <span>Manage Observations</span>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>Created</th>
                    <th>File .fil</th>
                    <th>Best SNR</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($observations as $observation): ?>
                    <tr>
                        <td>
                            <?php echo $observation["created_at"]; ?>
                        </td>
                        <td>
                            <?php echo $observation["source_file"]; ?>
                        </td>
                        <td>
                            <?php echo number_format($observation["best_snr"], 2); ?>
                        </td>
                        <td>
                            <button
                                class="btn btn-sm btn-danger btn-delete"
                                data-id="<?php echo $observation["id"]; ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function () {
        if (!confirm('Delete this observation?')) {
            return;
        }
        const id = this.dataset.id;
        const row = this.closest('tr');
        fetch('delete_observation.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === 'OK') {
                row.remove();
            } else {
                alert('Delete failed');
            }
        });
    });
});
</script>

<?php include "../include/footer.php";
?>
