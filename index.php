<?php
require __DIR__ . "/src/bootstrap.php";
head("Overview");
?>
<section class="hero">
    <div>
        <div class="kicker">MRI research &nbsp; / &nbsp; Student project</div>
        <h1>Brain tumour<br><em>classification</em></h1>
        <p>Explore a brain MRI slice, adjust its contrast and run our trained NeuroLink-CNN V3 to classify four MRI image categories.</p>
        <div class="actions">
            <a class="btn primary" href="scan.php?sample=1">Try sample MRI &nbsp; →</a>
            <a class="btn" href="research.php">Explore research</a>
        </div>
        <small>Guest access · No account required</small>
    </div>
    <figure class="brain">
        <canvas width="800" height="720" id="brain" aria-label="Illustrative rotating brain surface"></canvas>
        <figcaption><span>FIG 01 &nbsp; / &nbsp; Cortical surface</span><button id="rotate">Pause Ⅱ</button></figcaption>
    </figure>
</section>
<section class="features">
    <a href="scan.php"><b>01 &nbsp; / &nbsp; Inspect</b><h2>MRI viewer ↗</h2><p>Measure distances, explore intensity and change colour maps.</p></a>
    <a href="research.php#dataset"><b>02 &nbsp; / &nbsp; Explore</b><h2>Dataset &amp; labels ↗</h2><p>Review the four proposed classes and the image preprocessing steps.</p></a>
    <a href="performance.php"><b>03 &nbsp; / &nbsp; Evaluate</b><h2>Model results ↗</h2><p>Compare actual NeuroLink-CNN V1–V4 development validation results.</p></a>
</section>
<script type="module" src="assets/js/brain.js"></script>
<?php foot(); ?>
