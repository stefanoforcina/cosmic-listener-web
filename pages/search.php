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
$min_frequency = $result["min_frequency"];
$max_frequency = $result["max_frequency"];
$min_mean = $result["min_mean"];
$max_mean = $result["max_mean"];
$min_std = $result["min_std"];
$max_std = $result["max_std"];
$min_peak = $result["min_peak"];
$max_peak = $result["max_peak"];
$min_snr = $result["min_snr"];
$max_snr = $result["max_snr"];
?>

<div class="container">
<div class="card shadow mb-4">
    <div class="card-header">
        <span>Search</span>
    </div>
    <div class="card-body">
        <form method="get">
            <div class="row g-3">
                <div class="col-md-2">
                    <label for="channel_min" class="form-label">Channel</label>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="channel_min" name="channel_min">
                        <option value="">Min</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="channel_max" name="channel_max">
                        <option value="">Max</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="frequency_min" class="form-label">Frequency [MHz]</label>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="frequency_min" name="frequency_min">
                        <option value="">Min</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="frequency_max" name="frequency_max">
                        <option value="">Max</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="mean_power_min" class="form-label">Mean Power</label>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="mean_power_min" name="mean_power_min">
                        <option value="">Min</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="mean_power_max" name="mean_power_max">
                        <option value="">Max</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="std_dev_min" class="form-label">Std Dev</label>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="std_dev_min" name="std_dev_min">
                        <option value="">Min</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="std_dev_max" name="std_dev_max">
                        <option value="">Max</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="peak_power_min" class="form-label">Peak Power</label>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="peak_power_min" name="peak_power_min">
                        <option value="">Min</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="peak_power_max" name="peak_power_max">
                        <option value="">Max</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="snr_min" class="form-label">SNR [σ]</label>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="snr_min" name="snr_min">
                        <option value="">Min</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" id="snr_max" name="snr_max">
                        <option value="">Max</option>
                    </select>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-sm btn-primary">
                        Filter
                    </button>
                    <a href="?" class="btn btn-sm btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
        </div>
    </div>
</div>

<?php include "../include/footer.php";
?>
