<?php

require_once __DIR__ . "/../models/job.php";

class JobController {

    public function index() {
        try {
            $jobModel = new Job();
            $jobs = $jobModel->getAll();

            echo json_encode([
                "success" => true,
                "data" => $jobs
            ]);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Failed to fetch jobs"
            ]);
        }
    }

    public function show($id) {

        if (!is_numeric($id)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid job ID"
            ]);
            return;
        }

        $jobModel = new Job();
        $job = $jobModel->getById($id);

        if (!$job) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Job not found"
            ]);
            return;
        }

        echo json_encode([
            "success" => true,
            "data" => $job
        ]);
    }

    public function store() {

        try {

            $data = json_decode(file_get_contents("php://input"), true);

            $jobModel = new Job();
            $job = $jobModel->create($data);

            http_response_code(201);
            echo json_encode([
                "success" => true,
                "data" => $job
            ]);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Failed to create job"
            ]);
        }
    }

    public function update($id) {

        if (!is_numeric($id)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid job ID"
            ]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $jobModel = new Job();
        $updated = $jobModel->update($id, $data);

        echo json_encode([
            "success" => true,
            "data" => $updated
        ]);
    }

    public function destroy($id) {

        if (!is_numeric($id)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid job ID"
            ]);
            return;
        }

        $jobModel = new Job();
        $jobModel->delete($id);

        echo json_encode([
            "success" => true,
            "message" => "Job deleted successfully"
        ]);
    }
}