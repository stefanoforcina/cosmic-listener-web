<?php
include "include/header.php";
include "include/nav.php";

$observation = null;
$channels = [];
$topSignals = [];

if (isset($_POST["observation_id"])) {
    $db = new SQLite3("data/observation.db");

    /* QUERY OBSERVATON */
    $stmt = $db->prepare("
        SELECT *
        FROM observations
        WHERE id = :id
    ");
    $stmt->bindValue(":id", (int) $_POST["observation_id"], SQLITE3_INTEGER);
    $result = $stmt->execute();
    $observation = $result->fetchArray(SQLITE3_ASSOC);

    /* QUERY CHANNELS WITH PAGINATION */
    $page = isset($_POST["page"]) ? (int) $_POST["page"] : 1;
    $limit = 100;
    $offset = ($page - 1) * $limit;

    $stmt = $db->prepare("
            SELECT *
            FROM channels
            WHERE observation_id = :id
            ORDER BY channel ASC
            LIMIT 100 OFFSET :offset
        ");
    $stmt->bindValue(":id", (int) $_POST["observation_id"], SQLITE3_INTEGER);
    $stmt->bindValue(":offset", $offset, SQLITE3_INTEGER);
    $result = $stmt->execute();
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $channels[] = $row;
    }

    /* QUERY TOP 20 SIGNALS */
    $stmt = $db->prepare("
        SELECT *
        FROM channels
        WHERE observation_id = :id
        ORDER BY snr_score DESC
        LIMIT 20
    ");
    $stmt->bindValue(":id", (int) $_POST["observation_id"], SQLITE3_INTEGER);
    $result = $stmt->execute();
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $topSignals[] = $row;
    }

    /* QUERY NUMBER OF CHANNELS */
    $stmt = $db->prepare("
        SELECT COUNT(*)
        AS total
        FROM channels
        WHERE observation_id = :id
    ");
    $stmt->bindValue(":id", (int) $_POST["observation_id"], SQLITE3_INTEGER);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $totalChannels = $row["total"];
    $totalPages = ceil($totalChannels / 100);

    $db->close();

    $formatVersion = $observation["format_version"];
    $machineId = $observation["machine_id"];
    $telescopeId = $observation["telescope_id"];
    $sourceRaj = $observation["src_raj"];
    $sourceDej = $observation["src_dej"];
    $azStart = $observation["az_start"];
    $zaStart = $observation["za_start"];
    $dataType = $observation["data_type"];
    $fch1 = $observation["fch1"];
    $foff = $observation["foff"];
    $nchans = $observation["nchans"];
    $nbeams = $observation["nbeams"];
    $ibeam = $observation["ibeam"];
    $nbits = $observation["nbits"];
    $tstart = $observation["tstart"];
    $tsamp = $observation["tsamp"];
    $nifs = $observation["nifs"];
    $sourceName = $observation["source_name"];
    $nChannels = $observation["nchans"];
    $nIntegrations = $observation["n_integrations"];
    $dtype = $observation["dtype"];
    $shape = [$observation["shape_rows"], $observation["shape_cols"]];
    $startMHz = $observation["freq_start_mhz"];
    $endMHz = $observation["freq_end_mhz"];
    $channelOffsetMHz = $observation["foff"];
    $samplingTime = $observation["tsamp"];
    $globalMin = $observation["stat_min"];
    $globalMax = $observation["stat_max"];
    $globalMean = $observation["stat_mean"];
    $globalStd = $observation["stat_std"];
    $globalMedian = $observation["stat_median"];
    $bestSnr = $observation["best_snr"];
    $candidateCount = $observation["candidate_count"];
    $rawDataFile = $observation["source_file"];
}
?>

<?php if ($observation): ?>

<body>
<div class="container-fluid p-4">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card h-100 alert alert-info shadow">
                <div class="card-body">
                    <h5>Total Channels</h5>
                    <h2><?php echo number_format($nchans); ?></h2>
                    <small>spectral bins</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 alert alert-warning shadow">
                <div class="card-body">
                    <h5>Frequency Range</h5>
                    <h2>
                        <?php echo number_format($startMHz, 2); ?>
                        <span class="text-secondary">→</span>
                        <?php echo number_format($endMHz, 2); ?>
                    </h2>
                    <small>
                        MHz
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 alert alert-primary shadow">
                <div class="card-body">
                    <h5>Peak Signal</h5>
                    <h2><?php echo number_format($globalMax, 2); ?></h2>
                    <small>a.u.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 alert alert-success shadow">
                <div class="card-body">
                    <h5>Best SNR</h5>
                    <h2><?php echo number_format($bestSnr, 2); ?></h2>
                    <small>σ</small>
                </div>
            </div>
        </div>
    </div>
        <div class="row g-4 mb-4">
            <!-- OBSERVATION INFO -->
            <div class="col-lg-4">
                <div class="card bg-dark border-secondary h-100 shadow">
                    <div class="card-header">
                        Observation Information
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Source</span>
                                <span><?php echo $sourceName; ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Telescope ID</span>
                                <span><?php echo $telescopeId; ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Machine ID</span>
                                <span><?php echo $machineId; ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Integrations</span>
                                <span><?php echo number_format($nIntegrations); ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Data Type</span>
                                <span><?php echo $dtype; ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Bits</span>
                                <span><?php echo $nbits; ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- SKY COORDINATES -->
            <div class="col-lg-4">
                <div class="card bg-dark border-secondary h-100 shadow">
                    <div class="card-header">
                        Sky Coordinates
                    </div>
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <small class="text-secondary mb-2">
                            Right Ascension
                        </small>
                        <div class="fs-3 mb-4 text-info">
                            <h2><?php echo $sourceRaj; ?></h2>
                        </div>
                        <small class="text-secondary mb-2">
                            Declination
                        </small>
                        <div class="fs-3 text-warning">
                             <h2><?php echo $sourceDej; ?> </h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FREQUENCY DETAILS -->
            <div class="col-lg-4">
                <div class="card bg-dark border-secondary h-100 shadow">
                    <div class="card-header">
                        Frequency Details
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Start Frequency</span>
                                <span><?php echo number_format($startMHz, 6); ?> MHz</span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>End Frequency</span>
                                <span><?php echo number_format($endMHz, 6); ?> MHz</span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Channel Offset</span>
                                <span><?php echo number_format($channelOffsetMHz, 9); ?> MHz</span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Total Channels</span>
                                <span><?php echo number_format($nChannels); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <!-- GLOBAL STATISTICS -->
            <div class="col-lg-6">
                <div class="card bg-dark border-secondary h-100 shadow">
                    <div class="card-header">
                        Global Statistics
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Mean</span>
                                <span><?php echo number_format($globalMean, 2); ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Median</span>
                                <span><?php echo number_format($globalMedian, 2); ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Standard Deviation</span>
                                <span><?php echo number_format($globalStd, 2); ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Minimum</span>
                                <span><?php echo number_format($globalMin, 2); ?></span>
                            </li>
                            <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                                <span>Maximum</span>
                                <span><?php echo number_format($globalMax, 2); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <!-- TECHNICAL METADATA -->
        <div class="col-lg-6">
        <div class="card bg-dark border-secondary h-100 shadow">
            <div class="card-header">
                Technical Metadata
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Azimuth Start</span>
                        <span><?php echo $azStart; ?></span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Zenith Angle</span>
                        <span><?php echo $zaStart; ?></span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Number of Beams</span>
                        <span><?php echo $nbeams; ?></span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Beam ID</span>
                        <span><?php echo $ibeam; ?></span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Sampling Time</span>
                        <span><?php echo $samplingTime; ?> s</span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Number of IFs</span>
                        <span><?php echo $nifs; ?></span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Observation Start</span>
                        <span><?php echo $tstart; ?></span>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between align-items-start">
                        <span>Raw File</span>
                        <span class="text-break text-end ms-3"><?php echo $rawDataFile; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    </div>
    <div class="card mb-4 shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Signal Analysis</span>
            <select id="chartSelector" class="form-select w-auto">
                <option value="means">Mean Spectrum</option>
                <option value="scores">SNR Score</option>
                <option value="stds">Standard Deviation</option>
                <option value="maxs">Peak Intensity</option>
            </select>
        </div>
        <div class="card-body">
            <div style="height:500px;">
                <canvas id="mainChart"></canvas>
            </div>
        </div>
    </div>

<!-- TOP 20 SIGNALS -->
<div class="card shadow mb-4">
    <div class="card-header">
        <span>Top 20 Signals</span>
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
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topSignals as $index => $signal): ?>
                    <tr>
                        <td>
                            <?php echo $signal["channel"]; ?>
                        </td>
                        <td>
                            <?php echo number_format($signal["frequency_mhz"], 6); ?>
                        </td>
                        <td>
                            <?php echo number_format($signal["mean"], 2); ?>
                        </td>
                        <td>
                            <?php echo number_format($signal["std"], 2); ?>
                        </td>
                        <td>
                            <?php echo number_format($signal["max"], 2); ?>
                        </td>
                        <td>
                            <?php echo number_format($signal["snr_score"], 2); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ALL SIGNALS -->
    <div class="card shadow">
        <div class="card-header">
            <span>Channel Statistics</span>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover table-striped" id="channelsTable">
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

                    <?php foreach ($channels as $channel): ?>
                        <tr>
                            <td>
                                <?php echo $channel["channel"]; ?>
                            </td>
                            <td>
                                <?php echo number_format($channel["frequency_mhz"], 6); ?>
                            </td>
                            <td>
                                <?php echo number_format($channel["mean"], 2); ?>
                            </td>
                            <td>
                                <?php echo number_format($channel["std"], 2); ?>
                            </td>
                            <td>
                                <?php echo number_format($channel["max"], 2); ?>
                            </td>
                            <td>
                                <?php echo number_format($channel["snr_score"], 2); ?>
                            </td>
                            <td>
                                <?php if ($channel["candidate"]): ?>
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
                    <?php endforeach; ?>
                </tbody>
            </table>

            <form method="POST" class="mt-3">
                <input
                    type="hidden"
                    name="observation_id"
                    value="<?php echo $_POST["observation_id"]; ?>"
                >
                <nav aria-label="Channels pagination">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $page <= 1 ? "disabled" : ""; ?>">
                            <button
                                type="submit"
                                name="page"
                                value="<?php echo $page - 1; ?>"
                                class="page-link"
                            >
                                Previous
                            </button>
                        </li>
                        <li class="page-item">
                            <span class="page-link" style="color: #adb5bd;">
                                Page
                                <input
                                    type="number"
                                    name="page"
                                    min="1"
                                    max="<?php echo $totalPages; ?>"
                                    value="<?php echo $page; ?>"
                                    onchange="this.form.submit()"
                                    style="
                                        width:70px;
                                        display:inline-block;
                                        padding:0 .25rem;
                                        margin:0 .25rem;
                                        height:24px;
                                        font-size:.875rem;
                                    "
                                >
                                of <?php echo $totalPages; ?>
                            </span>
                        </li>
                        <li class="page-item <?php echo $page >= $totalPages ? "disabled" : ""; ?>">
                            <button
                                type="submit"
                                name="page"
                                value="<?php echo $page + 1; ?>"
                                class="page-link"
                            >
                                Next
                            </button>
                        </li>
                    </ul>
                </nav>
            </form>
        </div>
    </div>

    <?php include "include/aladin.php"; ?>

    <?php else: ?>

        <div class="alert alert-info">
            Select an observation database to begin analysis.
        </div>

    <?php endif; ?>

</div>

<?php
$chartChannels = [];
$chartMeans = [];
$chartScores = [];
$chartStds = [];
$chartMaxs = [];
foreach ($channels as $channel) {
    $chartChannels[] = $channel["channel"];
    $chartMeans[] = $channel["mean"];
    $chartScores[] = $channel["snr_score"];
    $chartStds[] = $channel["std"];
    $chartMaxs[] = $channel["max"];
}
?>

<script>
window.cosmicData = {
    means: <?php echo json_encode($chartMeans); ?>,
    scores: <?php echo json_encode($chartScores); ?>,
    stds: <?php echo json_encode($chartStds); ?>,
    maxs: <?php echo json_encode($chartMaxs); ?>,
    channels: <?php echo json_encode($chartChannels); ?>
};
</script>

<script src="assets/js/app-chart.js"></script>

<script>
$(document).ready(function () {
    $('#channelsTable').DataTable({
        paging: false,
        info: false
    });
});
</script>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("dbFileInput").addEventListener("change", function () {
    const file = this.files[0];
    if (!file) {
        return;
    }
    const formData = new FormData();
    formData.append("observation_db", file);
    fetch("upload-observation.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const select = document.getElementById("observationSelect");
        select.innerHTML =
            '<option value="">Select observation</option>';
        data.observations.forEach(obs => {
            const option = document.createElement("option");
            option.value = obs.id;
            option.textContent = obs.source_file;

            select.appendChild(option);
        });
        select.classList.remove("d-none");
    });
});
</script>

<script>
document.getElementById("observationSelect").addEventListener("change", function () {
    document.getElementById("btnAnalyze").disabled =
        !this.value;
});
</script>

</body>
<?php include "include/footer.php"; ?>
</html>
