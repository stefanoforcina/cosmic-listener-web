<?php

ini_set("display_errors", 1);
error_reporting(E_ALL);

$db = new SQLite3("../data/observation.db");

$where = [];

if ($_POST["channel_min"] != "") {
    $where[] = "channel >= :channel_min";
}
if ($_POST["channel_max"] != "") {
    $where[] = "channel <= :channel_max";
}
if ($_POST["frequency_min"] != "") {
    $where[] = "frequency_mhz >= :frequency_min";
}
if ($_POST["frequency_max"] != "") {
    $where[] = "frequency_mhz <= :frequency_max";
}
if ($_POST["mean_power_min"] != "") {
    $where[] = "mean >= :mean_power_min";
}
if ($_POST["mean_power_max"] != "") {
    $where[] = "mean <= :mean_power_max";
}
if ($_POST["std_dev_min"] != "") {
    $where[] = "std >= :std_dev_min";
}
if ($_POST["std_dev_max"] != "") {
    $where[] = "std <= :std_dev_max";
}
if ($_POST["peak_power_min"] != "") {
    $where[] = "max >= :peak_power_min";
}
if ($_POST["peak_power_max"] != "") {
    $where[] = "max <= :peak_power_max";
}
if ($_POST["snr_min"] != "") {
    $where[] = "snr_score >= :snr_min";
}
if ($_POST["snr_max"] != "") {
    $where[] = "snr_score <= :snr_max";
}

/* QUERY RESULTS */

$sql = "
    SELECT *
    FROM channels
";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY channel ASC";
$stmt = $db->prepare($sql);

if ($_POST["channel_min"] != "") {
    $stmt->bindValue(":channel_min", (int) $_POST["channel_min"], SQLITE3_INTEGER);
}
if ($_POST["channel_max"] != "") {
    $stmt->bindValue(":channel_max", (int) $_POST["channel_max"], SQLITE3_INTEGER);
}
if ($_POST["frequency_min"] != "") {
    $stmt->bindValue(":frequency_min", (float) $_POST["frequency_min"], SQLITE3_FLOAT);
}
if ($_POST["frequency_max"] != "") {
    $stmt->bindValue(":frequency_max", (float) $_POST["frequency_max"], SQLITE3_FLOAT);
}
if ($_POST["mean_power_min"] != "") {
    $stmt->bindValue(":mean_power_min", (float) $_POST["mean_power_min"], SQLITE3_FLOAT);
}
if ($_POST["mean_power_max"] != "") {
    $stmt->bindValue(":mean_power_max", (float) $_POST["mean_power_max"], SQLITE3_FLOAT);
}
if ($_POST["std_dev_min"] != "") {
    $stmt->bindValue(":std_dev_min", (float) $_POST["std_dev_min"], SQLITE3_FLOAT);
}
if ($_POST["std_dev_max"] != "") {
    $stmt->bindValue(":std_dev_max", (float) $_POST["std_dev_max"], SQLITE3_FLOAT);
}
if ($_POST["peak_power_min"] != "") {
    $stmt->bindValue(":peak_power_min", (float) $_POST["peak_power_min"], SQLITE3_FLOAT);
}
if ($_POST["peak_power_max"] != "") {
    $stmt->bindValue(":peak_power_max", (float) $_POST["peak_power_max"], SQLITE3_FLOAT);
}
if ($_POST["snr_min"] != "") {
    $stmt->bindValue(":snr_min", (float) $_POST["snr_min"], SQLITE3_FLOAT);
}
if ($_POST["snr_max"] != "") {
    $stmt->bindValue(":snr_max", (float) $_POST["snr_max"], SQLITE3_FLOAT);
}
$result = $stmt->execute();

/* QUERY TOTAL RESULTS */

$sql_count = "
    SELECT COUNT(*)
    FROM channels
";
if (!empty($where)) {
    $sql_count .= " WHERE " . implode(" AND ", $where);
}
$stmt_count = $db->prepare($sql_count);

if ($_POST["channel_min"] != "") {
    $stmt_count->bindValue(":channel_min", (int) $_POST["channel_min"], SQLITE3_INTEGER);
}
if ($_POST["channel_max"] != "") {
    $stmt_count->bindValue(":channel_max", (int) $_POST["channel_max"], SQLITE3_INTEGER);
}
if ($_POST["frequency_min"] != "") {
    $stmt_count->bindValue(":frequency_min", (float) $_POST["frequency_min"], SQLITE3_FLOAT);
}
if ($_POST["frequency_max"] != "") {
    $stmt_count->bindValue(":frequency_max", (float) $_POST["frequency_max"], SQLITE3_FLOAT);
}
if ($_POST["mean_power_min"] != "") {
    $stmt_count->bindValue(":mean_power_min", (float) $_POST["mean_power_min"], SQLITE3_FLOAT);
}
if ($_POST["mean_power_max"] != "") {
    $stmt_count->bindValue(":mean_power_max", (float) $_POST["mean_power_max"], SQLITE3_FLOAT);
}
if ($_POST["std_dev_min"] != "") {
    $stmt_count->bindValue(":std_dev_min", (float) $_POST["std_dev_min"], SQLITE3_FLOAT);
}
if ($_POST["std_dev_max"] != "") {
    $stmt_count->bindValue(":std_dev_max", (float) $_POST["std_dev_max"], SQLITE3_FLOAT);
}
if ($_POST["peak_power_min"] != "") {
    $stmt_count->bindValue(":peak_power_min", (float) $_POST["peak_power_min"], SQLITE3_FLOAT);
}
if ($_POST["peak_power_max"] != "") {
    $stmt_count->bindValue(":peak_power_max", (float) $_POST["peak_power_max"], SQLITE3_FLOAT);
}
if ($_POST["snr_min"] != "") {
    $stmt_count->bindValue(":snr_min", (float) $_POST["snr_min"], SQLITE3_FLOAT);
}
if ($_POST["snr_max"] != "") {
    $stmt_count->bindValue(":snr_max", (float) $_POST["snr_max"], SQLITE3_FLOAT);
}

$count_result = $stmt_count->execute();
$total_results = $count_result->fetchArray(SQLITE3_NUM)[0];
?>

<div class="card shadow">
    <div class="card-header">
        <span>Results <?php echo $total_results; ?></span>
    </div>
    <div class="card-body table-responsive">
<table class="table table-hover table-striped">
    <thead>
        <tr>
            <th>Channel</th>
            <th>Frequency [MHz]</th>
            <th>Mean Power</th>
            <th>Std Dev</th>
            <th>Peak Power</th>
            <th>SNR [σ]</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)) { ?>
        <tr>
            <td><?php echo $row["channel"]; ?></td>
            <td><?php echo $row["frequency_mhz"]; ?></td>
            <td><?php echo $row["mean"]; ?></td>
            <td><?php echo $row["std"]; ?></td>
            <td><?php echo $row["max"]; ?></td>
            <td><?php echo $row["snr_score"]; ?></td>
            <td>
                <?php if ($row["candidate"]): ?>
                    <span class="badge text-bg-success">
                        Candidate
                    </span>
                <?php else: ?>
                    <span class="badge text-bg-warning">
                        Noise
                    </span>
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
    </div>
</div>
