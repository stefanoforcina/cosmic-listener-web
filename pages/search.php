<?php
include "../include/header.php";
include "../include/nav.php";

$db = new SQLite3("../data/observation.db");
?>

<div class="container">
<div class="card shadow mb-4">
    <div class="card-header">
        <span>Search</span>
    </div>
    <div class="card-body">
<form method="get">
    <div class="row g-3">

        <div class="col-12">
            <h5>Channel</h5>
        </div>

        <div class="col-md-6">
            <label for="channel_min" class="form-label">Min</label>
            <select class="form-select" id="channel_min" name="channel_min">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="channel_max" class="form-label">Max</label>
            <select class="form-select" id="channel_max" name="channel_max">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-12">
            <h5>Frequency [MHz]</h5>
        </div>

        <div class="col-md-6">
            <label for="frequency_min" class="form-label">Min</label>
            <select class="form-select" id="frequency_min" name="frequency_min">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="frequency_max" class="form-label">Max</label>
            <select class="form-select" id="frequency_max" name="frequency_max">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-12">
            <h5>Mean Power</h5>
        </div>

        <div class="col-md-6">
            <label for="mean_power_min" class="form-label">Min</label>
            <select class="form-select" id="mean_power_min" name="mean_power_min">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="mean_power_max" class="form-label">Max</label>
            <select class="form-select" id="mean_power_max" name="mean_power_max">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-12">
            <h5>Std Dev</h5>
        </div>

        <div class="col-md-6">
            <label for="std_dev_min" class="form-label">Min</label>
            <select class="form-select" id="std_dev_min" name="std_dev_min">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="std_dev_max" class="form-label">Max</label>
            <select class="form-select" id="std_dev_max" name="std_dev_max">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-12">
            <h5>Peak Power</h5>
        </div>

        <div class="col-md-6">
            <label for="peak_power_min" class="form-label">Min</label>
            <select class="form-select" id="peak_power_min" name="peak_power_min">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="peak_power_max" class="form-label">Max</label>
            <select class="form-select" id="peak_power_max" name="peak_power_max">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-12">
            <h5>SNR [σ]</h5>
        </div>

        <div class="col-md-6">
            <label for="snr_min" class="form-label">Min</label>
            <select class="form-select" id="snr_min" name="snr_min">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="snr_max" class="form-label">Max</label>
            <select class="form-select" id="snr_max" name="snr_max">
                <option value="">Any</option>
            </select>
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>
            <button type="reset" class="btn btn-secondary">
                Reset
            </button>
        </div>

    </div>
</form>
</div>
</div>
</div>

<?php include "../include/footer.php";
?>
