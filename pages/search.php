<?php
include "../include/header.php";
include "../include/nav.php";

$db = new SQLite3("../data/observation.db");
$channels = null;

/* QUERY CHANNELS */
$stmt = $db->prepare("
        SELECT *
        FROM channels
    ");
$result = $stmt->execute();
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $channels[] = $row;
}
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
                        <?php
                        $channels_ord = array_column($channels, "channel");
                        sort($channels_ord, SORT_NUMERIC);
                        foreach ($channels_ord as $channel_ord): ?>
                        <option value="<?php echo $channel_ord; ?>"><?php echo $channel_ord; ?></option>
                        <?php endforeach;
                        ?>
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
                        <?php
                        $frequencies = array_column($channels, "frequency_mhz");
                        sort($frequencies, SORT_NUMERIC);
                        foreach ($frequencies as $frequency): ?>
                        <option value="<?php echo $frequency; ?>"><?php echo $frequency; ?></option>
                        <?php endforeach;
                        ?>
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
