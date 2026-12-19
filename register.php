<?php
declare(strict_types=1);
require __DIR__ . "/src/bootstrap.php";
$err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $pw = $_POST["password"] ?? "";
    if ($name === "" || strlen($name) > 80) {
        $err = "Enter your name (up to 80 bytes).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Enter a valid email address.";
    } elseif (strlen($pw) < 8) {
        $err = "Use a password of at least 8 characters.";
    } elseif ($pw !== ($_POST["confirm"] ?? "")) {
        $err = "The passwords do not match.";
    } else {
        try {
            $s = db()->prepare(
                "INSERT INTO users (name, email, pass) VALUES (?, ?, ?)",
            );
            $s->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT)]);
            login_user((int) db()->lastInsertId(), $name);
            header("Location: scan.php");
            exit();
        } catch (PDOException $ex) {
            $err =
                $ex->getCode() === "23000"
                    ? "That email is already registered."
                    : "Could not create the account. Open Local setup to initialize MySQL.";
        }
    }
}
head("Create account");
?>
<form class="card" method="post">
  <h2>Create account</h2>
  <?php if ($err): ?>
  <p class="err" role="alert"><?= e($err) ?></p>
  <?php endif; ?>
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>" />
  <label>
    Name
    <input name="name" required maxlength="80" autocomplete="name" />
  </label>
  <label>
    Email
    <input type="email" name="email" required autocomplete="email" />
  </label>
  <label>
    Password (8+ characters)
    <input type="password" name="password" required minlength="8" autocomplete="new-password" />
  </label>
  <label>
    Confirm password
    <input type="password" name="confirm" required minlength="8" autocomplete="new-password" />
  </label>
  <button class="btn primary wide">Create account</button>
  <p class="muted">
    Already registered?
    <a href="login.php">Sign in</a>
  </p>
  <p class="muted">Need help? <a href="setup.php">Check database setup</a>.</p>
</form>
<?php foot(); ?>
