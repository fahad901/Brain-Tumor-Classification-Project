<?php
declare(strict_types=1);
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES);
}
function csrf(): string
{
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(16));
}
function check_csrf(): void
{
    if (!hash_equals(csrf(), $_POST["csrf"] ?? "")) {
        http_response_code(419);
        exit("Invalid session token. Go back and try again.");
    }
}
function user(): ?array
{
    return $_SESSION["user"] ?? null;
}
function require_login(): array
{
    if (!user()) {
        header("Location: login.php");
        exit();
    }
    return user();
}
function login_user(int $id, string $name): void
{
    session_regenerate_id(true);
    $_SESSION["user"] = ["id" => $id, "name" => $name];
}
