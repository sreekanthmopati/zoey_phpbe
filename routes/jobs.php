<?php

require_once __DIR__ . "/../controllers/JobController.php";

$jobController = new JobController();

$router->get("/jobs", [$jobController, "index"]);
$router->get("/jobs/{id}", [$jobController, "show"]);
$router->post("/jobs", [$jobController, "store"]);
$router->put("/jobs/{id}", [$jobController, "update"]);
$router->delete("/jobs/{id}", [$jobController, "destroy"]);