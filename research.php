<?php
require __DIR__ . "/src/bootstrap.php";
head("Research");
?>
<div class="kicker">Research / 01</div>
<h1>From slice to score</h1>
<p class="lead">Can a classifier distinguish four proposed MRI labels on previously unseen images?</p>
<div class="split">
    <div class="box">
        <b>Interactive pipeline</b>
        <details open><summary>01 &nbsp; Select a slice</summary>Open a de-identified PNG or JPEG. Zoom, colour maps and contrast change the preview only.</details>
        <details><summary>02 &nbsp; Prepare the pixels</summary>The default Python adapter resizes the original to 224 × 224, converts it to RGB and divides pixel values by 255. Match these steps to the training notebook.</details>
        <details><summary>03 &nbsp; Run inference</summary>With a compatible trained model connected, Keras returns four class scores. The index of the highest score determines the displayed label.</details>
        <details><summary>04 &nbsp; Evaluate mistakes</summary>Compare predictions with reference labels on a held-out test set. Keep images from each patient in a single split to avoid data leakage.</details>
        <a class="btn" href="performance.php">Explore evaluation →</a>
    </div>
    <div class="box" id="dataset">
        <b>Dataset explorer</b>
        <h2>Reference images</h2>
        <select id="label" aria-label="Filter by label"></select>
        <p id="description"></p>
        <div id="gallery"></div>
        <p id="source"></p>
    </div>
</div>
<h2>Project team</h2>
<p id="team"></p>
<script type="module" src="assets/js/dataset.js"></script>
<?php foot(); ?>
