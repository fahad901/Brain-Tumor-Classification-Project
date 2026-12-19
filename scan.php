<?php require __DIR__ . "/src/bootstrap.php"; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#12151a" />
    <title>NeuroLink AI · Scan viewer</title>
    <link rel="stylesheet" href="assets/css/scanner.css" />
    <script type="module" src="assets/js/scanner.js"></script>
  </head>
  <body data-catalog="sample.json" data-csrf="<?= e(csrf()) ?>">
    <div class="app">
      <header class="top">
        <a class="brand" href="index.php">NeuroLink AI</a>
        <span id="fname" class="fname">No scan loaded</span>
        <div class="top-actions">
          <button id="open">Open scan</button>
          <button id="sample">Load sample</button>
          <button id="export" disabled>Export view</button>
          <button id="screen">Full screen</button>
          <button id="about" class="ghost">About</button>
          <?php if (user()): ?>
          <a class="lnk" href="history.php">History</a>
          <form action="logout.php" method="post" class="scanner-logout"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="lnk" type="submit">Sign out</button></form>
          <?php else: ?>
          <a class="lnk" href="login.php">Sign in</a>
          <a class="lnk" href="register.php">Register</a>
          <?php endif; ?>
          <input type="file" id="file" accept="image/jpeg,image/png" hidden />
        </div>
      </header>

      <nav class="tools" aria-label="Tools">
        <button data-tool="window" class="on" title="Window / level (1)">
          ◐
          <small>Window</small>
        </button>
        <button data-tool="pan" title="Pan (2)">
          ✥
          <small>Pan</small>
        </button>
        <button data-tool="measure" title="Measure (3)">
          ⟷
          <small>Measure</small>
        </button>
        <button id="invert" title="Invert (I)">
          ◑
          <small>Invert</small>
        </button>
        <button id="reset" title="Reset view (R)">
          ⟲
          <small>Reset</small>
        </button>
      </nav>

      <main class="stage" id="stage">
        <canvas id="view"></canvas>
        <div class="hud tl" id="hudL"></div>
        <div class="hud br" id="hudR"></div>
        <div class="empty" id="empty">
          <h1>Drop a brain MRI here</h1>
          <p>
            JPG or PNG, up to 10 MB. Preview stays in your browser. Use de-identified images only.
          </p>
          <p>
            <button id="open2" class="primary">Choose a file</button>
            <button id="sample2">or try the sample</button>
          </p>
        </div>
      </main>

      <aside class="panel">
        <section>
          <h2>NeuroLink-CNN V3 Classifier</h2>
          <p class="service-status" id="service-status" role="status">Checking local AI service…</p>
          <button id="run" class="primary wide" disabled>Run classifier →</button>
          <div id="result" aria-live="polite"></div>
          <div id="comparison" hidden>
            <label class="row">
              <input type="checkbox" id="cam" />
              Grad-CAM overlay
            </label>
            <label>
              Reveal heatmap
              <input type="range" id="reveal" value="50" />
            </label>
            <small>Shows influential regions, not tumour boundaries.</small>
          </div>
          <button class="wide" id="print" disabled>Print / Save PDF</button>
          <p class="note">Running sends the original image to the local server. <?= user() ? "Your filename and model scores are saved to history." : "Guest session · No saved history." ?></p>
          <button id="example">Explore illustrative scores (not AI)</button>
        </section>
        <section>
          <h2>Display</h2>
          <label>
            Colour map
            <select id="lut">
              <option value="gray">Grayscale</option>
              <option value="bone">Bone</option>
              <option value="hot">Hot</option>
              <option value="viridis">Viridis</option>
            </select>
          </label>
          <label>
            Window width
            <output id="wwv"></output>
            <input type="range" id="ww" min="1" max="255" value="255" />
          </label>
          <label>
            Window level
            <output id="wlv"></output>
            <input type="range" id="wl" min="0" max="255" value="128" />
          </label>
          <label class="row">
            <input type="checkbox" id="ov" />
            Highlight above
            <output id="thv">180</output>
          </label>
          <input
            type="range"
            id="thr"
            min="0"
            max="255"
            value="180"
            aria-label="Highlight threshold"
          />
        </section>
        <section>
          <h2>Intensity histogram</h2>
          <canvas id="hist" width="280" height="84"></canvas>
        </section>
        <section>
          <h2>Statistics</h2>
          <dl id="stats">
            <dt>Size</dt>
            <dd>–</dd>
          </dl>
        </section>
        <section>
          <h2>Measurements</h2>
          <label>
            Pixel size (mm)
            <input type="number" id="mm" min="0" step="0.01" placeholder="px only" />
          </label>
          <ol id="mlist">
            <li class="muted">Pick Measure, then click two points.</li>
          </ol>
          <button id="mclear" class="ghost">Clear</button>
        </section>
        <p class="note">
          Research only · No clinical diagnosis. Highlighting uses pixel brightness, not AI.
        </p>
      </aside>
    </div>
    <dialog id="info">
      <form method="dialog"><button class="close" aria-label="Close">×</button></form>
      <h2>NeuroLink AI</h2>
      <p>
        A student project for inspecting brain MRI images and running a trained classifier on them.
      </p>
      <p>
        Scroll to zoom. Drag with Window to change contrast, with Pan to move, or hold Shift to pan
        with any tool. Keys: 1 2 3 tools, I invert, R reset.
      </p>
      <p class="muted">Sample from Matplotlib's MRI example.</p>
    </dialog>
  </body>
</html>
