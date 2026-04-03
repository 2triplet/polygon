<?php require $_SERVER['DOCUMENT_ROOT']."/api/private/core.php";

use avalanche\ProjectAvalanche\Database;
use avalanche\ProjectAvalanche\Avalanche;
use avalanche\ProjectAvalanche\API;
use avalanche\ProjectAvalanche\PageBuilder;

if (!Avalanche::IsGameserverAuthorized()) PageBuilder::instance()->errorCode(404);

header("Pragma: no-cache");
header("Cache-Control: no-cache");
header("content-type: text/plain; charset=utf-8");

$UserID = API::GetParameter("GET", "UserID", "int");
Database::singleton()->run("UPDATE users SET Knockouts = Knockouts + 1 WHERE id = :UserID", [":UserID" => $UserID]);