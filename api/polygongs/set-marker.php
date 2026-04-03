<?php require $_SERVER['DOCUMENT_ROOT']."/api/private/core.php";

use avalanche\ProjectAvalanche\Database;
use avalanche\ProjectAvalanche\Avalanche;
use avalanche\ProjectAvalanche\PageBuilder;
use avalanche\ProjectAvalanche\API;

if (!Avalanche::IsGameserverAuthorized()) PageBuilder::instance()->errorCode(404);

header("content-type: text/plain; charset=utf-8");

$GameserverID = API::GetParameter("GET", "GameserverID", "int");
$Online = API::GetParameter("GET", "Online", "int");

Database::singleton()->run(
	"UPDATE GameServers SET Online = :Online, ActiveJobs = 0, LastUpdated = UNIX_TIMESTAMP() WHERE ServerID = :GameserverID",
	[":Online" => $Online, ":GameserverID" => $GameserverID]
);

echo "OK";