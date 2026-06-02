<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary mb-4">
    <div class="container-fluid">
        <div>
            <div class="navbar-brand fw-bold text-info mb-0">
                Cosmic Listener
            </div>
            <small class="text-secondary">
                Radio Signal Analysis
            </small>
        </div>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Signals
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Statistics
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                    >
                        Charts
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li>
                            <a class="dropdown-item" href="#">
                                Mean Spectrum
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                SNR Score
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                Peak Intensity
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                Noise Distribution
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                    >
                        Export
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li>
                            <a class="dropdown-item" href="#">
                                Export JSON
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                Export CSV
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                Export Report
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex gap-2">
                <form
                    action="index.php"
                    method="POST"
                    class="d-flex gap-2"
                >
                    <label
                        for="dbFileInput"
                        class="btn btn-outline-info btn-sm"
                        id="btnSelectDb"
                    >
                        New Observation
                    </label>
                    <div
                        class="d-flex align-items-center gap-2 text-info small font-monospace d-none"
                        id="selectedFileContainer"
                    >
                        <i class="bi bi-broadcast-pin"></i>
                        <span id="selectedFileName"></span>
                    </div>
                    <select
                        id="observationSelect"
                        name="observation_id"
                        class="form-select form-select-sm d-none"
                        style="width: 500px;"
                    >
                        <option value="">Select observation</option>
                    </select>
                    <button
                        type="submit"
                        class="btn btn-success btn-sm"
                        id="btnAnalyze"
                        disabled
                    >
                        Analyze
                    </button>
                    <input
                        type="file"
                        name="observation_db"
                        id="dbFileInput"
                        accept=".db"
                        hidden
                    >
                </form>
                <div id="uploadStatus" class="small mt-2"></div>
            </div>
        </div>
    </div>
</nav>
