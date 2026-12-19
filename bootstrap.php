<?php
declare(strict_types=1);
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/session.php";

// Keep the navigation identical across pages.
function head(string $title): void
{
    require __DIR__ . "/../views/header.php";
}

function foot(): void
{
    require __DIR__ . "/../views/footer.php";
}
