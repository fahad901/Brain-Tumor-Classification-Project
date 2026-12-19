<?php
require __DIR__ . "/src/bootstrap.php";
head("Performance");
?>
<div class="kicker">Research / 02</div>
<h1>NeuroLink AI · Model performance</h1>
<div class="notice">Measured on the 1,078-image development validation split. This is <strong>not</strong> an independent patient-level clinical evaluation. The visual-similarity grouping does not establish patient independence.</div>
<div class="box">
<h2>Recorded validation results</h2>
<div class="scroll"><table>
<thead><tr><th>Model</th><th>Validation accuracy</th><th>Validation loss</th><th>Notes</th></tr></thead>
<tbody>
<tr><td>NeuroLink-CNN V1</td><td>78.85%</td><td>0.5712</td><td>Initial CNN</td></tr>
<tr><td>NeuroLink-CNN V2</td><td>60.67%</td><td>1.0642</td><td>Lower performance</td></tr>
<tr><td><strong>NeuroLink-CNN V3</strong></td><td><strong>79.78%</strong></td><td><strong>0.5474</strong></td><td>Current demo model</td></tr>
<tr><td>NeuroLink-CNN V4</td><td>73.28%</td><td>0.7324</td><td>Brightness-augmentation experiment</td></tr>
</tbody></table></div>
<p>V4 was initialized from V3 and fine-tuned with random brightness augmentation. Brightness robustness has not yet been fully compared between V3 and V4.</p>
</div>
<div class="box"><h2>Interpretation</h2><p>V3 has the highest recorded validation accuracy. A small exploratory brightness study found sensitivity to intensity changes. The models are research prototypes, not medical diagnostic devices.</p><p>We do not display fabricated learning curves or confusion matrices. Those visualizations can be added once verified per-epoch histories and class-level counts are supplied.</p></div>
<?php foot(); ?>
