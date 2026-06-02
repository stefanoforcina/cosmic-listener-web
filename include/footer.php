<footer class="mt-5 border-top border-secondary py-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <!-- LEFT -->
            <div class="col-lg-3 mb-3 mb-lg-0">
                <div class="fw-bold text-info fs-5">
                    Cosmic Listener
                </div>
                <div class="text-secondary small">
                    Radio Signal Analysis
                </div>
            </div>
            <!-- CENTER -->
            <div class="col-lg-6 text-center mb-3 mb-lg-0">
                <div class="small text-secondary">
                    Observation analysis platform for
                    SIGPROC .fil radio astronomy datasets.
                </div>
            </div>
            <!-- RIGHT -->
            <div class="col-lg-3 text-lg-end text-center">
                <div class="small text-secondary">
                    Source:
                    <span class="text-light">
                        <?php echo $sourceName; ?>
                    </span>
                </div>
                <div class="small text-secondary">
                    Channels:
                    <span class="text-light">
                        <?php echo number_format($nChannels); ?>
                    </span>
                </div>
                <div class="small text-secondary">
                    Best SNR:
                    <span class="text-success">
                        <?php echo number_format($bestSnr, 2); ?>
                        σ
                    </span>
                </div>
            </div>
        </div>
        <!-- BOTTOM -->
        <div class="text-center text-secondary small mt-1">
            <i class="bi bi-c-circle"></i> <?php echo date("Y"); ?> Cosmic Listener
            · Created by Stefano Forcina
            · MIT License
        </div>
    </div>
</footer>
