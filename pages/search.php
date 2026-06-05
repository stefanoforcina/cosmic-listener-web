<?php
include "../include/header.php";
include "../include/nav.php";

$db = new SQLite3("../data/observation.db");

$sql = "
    SELECT
        MIN(channel) AS min_channel,
        MAX(channel) AS max_channel,
        MIN(frequency_mhz) AS min_frequency,
        MAX(frequency_mhz) AS max_frequency,
        MIN(mean) AS min_mean,
        MAX(mean) AS max_mean,
        MIN(std) AS min_std,
        MAX(std) AS max_std,
        MIN(max) AS min_peak,
        MAX(max) AS max_peak,
        MIN(snr_score) AS min_snr,
        MAX(snr_score) AS max_snr
    FROM channels
";

$result = $db->querySingle($sql, true);

$min_channel = $result["min_channel"];
$max_channel = $result["max_channel"];
$min_frequency = round($result["min_frequency"], 2);
$max_frequency = round($result["max_frequency"], 2);
$min_mean = round($result["min_mean"], 2);
$max_mean = round($result["max_mean"], 2);
$min_std = round($result["min_std"], 2);
$max_std = round($result["max_std"], 2);
$min_peak = round($result["min_peak"], 2);
$max_peak = round($result["max_peak"], 2);
$min_snr = round($result["min_snr"], 2);
$max_snr = round($result["max_snr"], 2);
?>

<div class="container">
<div class="card shadow mb-4">
    <div class="card-header">
        <span>Search</span>
    </div>
    <div class="card-body">
        <form id="search_form">
            <div class="row g-3">
                <div class="col-md-2">
                    <label for="channel_min" class="form-label">Channel</label>
                </div>
                <div class="col-md-2">
                    <span class="form-label badge text-bg-light ms-3"><?php echo $min_channel .
                        " - " .
                        $max_channel; ?></span>
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="channel_min"
                        name="channel_min"
                        placeholder="Min"
                    >
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="channel_max"
                        name="channel_max"
                        placeholder="Max"
                    >
                </div>
                <div class="col-md-2">
                    <label for="frequency_min" class="form-label">Frequency [MHz]</label>
                </div>
                <div class="col-md-2">
                    <span class="form-label badge text-bg-light ms-3"><?php echo $min_frequency .
                        " - " .
                        $max_frequency; ?></span>
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="frequency_min"
                        name="frequency_min"
                        placeholder="Min"
                    >
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="frequency_max"
                        name="frequency_max"
                        placeholder="Max"
                    >
                </div>
                <div class="col-md-2">
                    <label for="mean_power_min" class="form-label">Mean Power</label>
                </div>
                <div class="col-md-2">
                    <span class="form-label badge text-bg-light ms-3"><?php echo $min_mean .
                        " - " .
                        $max_mean; ?></span>
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="mean_power_min"
                        name="mean_power_min"
                        placeholder="Min"
                    >
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="mean_power_max"
                        name="mean_power_max"
                        placeholder="Max"
                    >
                </div>
                <div class="col-md-2">
                    <label for="std_dev_min" class="form-label">Std Dev</label>
                </div>
                <div class="col-md-2">
                    <span class="form-label badge text-bg-light ms-3"><?php echo $min_std .
                        " - " .
                        $max_std; ?></span>
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="std_dev_min"
                        name="std_dev_min"
                        placeholder="Min"
                    >
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="std_dev_max"
                        name="std_dev_max"
                        placeholder="Max"
                    >
                </div>
                <div class="col-md-2">
                    <label for="peak_power_min" class="form-label">Peak Power</label>
                </div>
                <div class="col-md-2">
                    <span class="form-label badge text-bg-light ms-3"><?php echo $min_peak .
                        " - " .
                        $max_peak; ?></span>
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="peak_power_min"
                        name="peak_power_min"
                        placeholder="Min"
                    >
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="peak_power_max"
                        name="peak_power_max"
                        placeholder="Max"
                    >
                </div>
                <div class="col-md-2">
                    <label for="snr_min" class="form-label">SNR [σ]</label>
                </div>
                <div class="col-md-2">
                    <span class="form-label badge text-bg-light ms-3"><?php echo $min_snr .
                        " - " .
                        $max_snr; ?></span>
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="snr_min"
                        name="snr_min"
                        placeholder="Min"
                    >
                </div>
                <div class="col-md-4">
                    <input
                        type="number"
                        class="form-control"
                        id="snr_max"
                        name="snr_max"
                        placeholder="Max"
                    >
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-sm btn-primary">
                        Filter
                    </button>
                    <a href="#" class="btn btn-sm btn-secondary" id="reset">
                        Reset
                    </a>
                </div>
            </div>
        </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div id="table_result" style="display:none"></div>
</div>

<script>
document.getElementById("search_form").addEventListener("submit", function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    fetch("results.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById("table_result").innerHTML = html;
        document.getElementById("table_result").style.display = "block";
    });
});
</script>

<script>
document.getElementById("reset").addEventListener("click", function(e) {
    e.preventDefault();
    document.getElementById("search_form").reset();
    document.getElementById("table_result").style.display = "none";
    document.getElementById("table_result").innerHTML = "";
});
</script>

<?php include "../include/footer.php";
?>
