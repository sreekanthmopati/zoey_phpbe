<?php

require_once __DIR__ . "/../controllers/applicationController.php";

$controller = new ApplicationController();

$router->post("/applications/apply", [$controller, "apply"]);
$router->post("/applications/track", [$controller, "track"]);