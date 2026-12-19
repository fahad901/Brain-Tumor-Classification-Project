<?php
declare(strict_types=1);
require __DIR__ . "/src/bootstrap.php";
$err = "";
$_SESSION["fails"] ??= 0;
try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        check_csrf();
        if (($_SESSION["lock"] ?? 0) > time()) {
            $err = "Too many attempts. Wait a minute and try again.";
        } else {
            $s = db()->prepare(
                "SELECT id, name, pass FROM users WHERE email = ?",
            );
            $s->execute([strtolower(trim($_POST["email"] ?? ""))]);
            $u = $s->fetch();
            if ($u && password_verify($_POST["password"] ?? "", $u["pass"])) {
                $_SESSION["fails"] = 0;
                login_user((int) $u["id"], $u["name"]);
                header("Location: scan.php");
                exit();
            }
            $err = "Wrong email or password.";
            if (++$_SESSION["fails"] >= 5) {
                $_SESSION["lock"] = time() + 60;
                $_SESSION["fails"] = 0;
            }
        }
    }
} catch (PDOException $error) {
    $err = "MySQL is not ready. Open Local setup to initialize the database.";
}
head("Sign in");
?>
<form class="card" method="post">
  <h2>Sign in</h2>
  <?php if ($err): ?>
  <p class="err" role="alert"><?= e($err) ?></p>
  <?php endif; ?>
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>" />
  <label>
    Email
    <input type="email" name="email" required autocomplete="email" />
  </label>
  <label>
    Password
    <input type="password" name="password" required autocomplete="current-password" />
  </label>
  <button class="btn primary wide">Sign in</button>
  <p class="muted">
    New here?
    <a href="register.php">Create an account</a>
  </p>
  <p class="muted">Login not working? <a href="setup.php">Open Local setup</a> to check MySQL and create the tables.</p>
</form>
<?php foot(); ?>
