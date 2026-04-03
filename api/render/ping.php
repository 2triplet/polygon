<?php require $_SERVER["DOCUMENT_ROOT"]."/api/private/core.php";

use avalanche\ProjectAvalanche\Database;
use avalanche\ProjectAvalanche\Avalanche;

Avalanche::RequireAPIKey("RenderServer");
header("content-type: text/plain");

Database::singleton()->run("UPDATE servers SET ping = UNIX_TIMESTAMP() WHERE id = 2");