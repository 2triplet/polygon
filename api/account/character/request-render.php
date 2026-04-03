<?php require $_SERVER['DOCUMENT_ROOT'].'/api/private/core.php';

use avalanche\ProjectAvalanche\Avalanche;
use avalanche\ProjectAvalanche\Thumbnails;
use avalanche\ProjectAvalanche\API;

API::initialize(["method" => "POST", "logged_in" => true, "secure" => true]);

Avalanche::RequestRender("Avatar", SESSION["user"]["id"]);

API::respond(200, true, "OK");