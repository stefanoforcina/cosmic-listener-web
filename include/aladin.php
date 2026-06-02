<div class="card mt-4 shadow">
    <div class="card-header">
        <span>Sky Coordinates</span>
    </div>
    <?php $aladinTarget = str_replace(
        ["h", "m", "s", "d"],
        [":", ":", "", ":"],
        $sourceRaj . " " . $sourceDej,
    ); ?>
    <div id="aladin-lite-div" style="width:100%;height:500px;"></div>
    <script type="text/javascript" src="https://aladin.cds.unistra.fr/AladinLite/api/v3/latest/aladin.js" charset="utf-8"></script>
    <script type="text/javascript">
    const targetCoords ="<?php echo trim($aladinTarget); ?>";
    let aladin;
    A.init.then(() => {
        aladin = A.aladin('#aladin-lite-div', {survey: "P/DSS2/color", fov:60, target: targetCoords});
    });
    </script>
</div>
