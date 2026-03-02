<?php

require_once __DIR__ . "/../models/job.php";
require_once __DIR__ . "/../services/MailService.php";

class ApplicationController {

    public function apply() {

        try {

            $jobId = $_POST['jobId'] ?? null;
            $applicantEmail = $_POST['applicantEmail'] ?? null;

            if (!$jobId || !$applicantEmail) {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => "Job ID and Applicant Email are required"
                ]);
                return;
            }

            if (!isset($_FILES['resume'])) {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => "PDF resume is required"
                ]);
                return;
            }

            $file = $_FILES['resume'];

            // Validate PDF
            if ($file['type'] !== "application/pdf") {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => "Only PDF files are allowed"
                ]);
                return;
            }

            // Validate 5MB
            if ($file['size'] > 5 * 1024 * 1024) {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => "File size exceeds 5MB"
                ]);
                return;
            }

            // 🔒 Fetch job from DB (exactly like Node)
            $jobModel = new Job();
            $job = $jobModel->getByJobId($jobId);

            if (!$job) {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "Job not found"
                ]);
                return;
            }

            $mailService = new MailService();
            $mailService->sendApplicationEmail(
                $job['jobId'],
                $applicantEmail,
                $job['description'],
                $file
            );

            echo json_encode([
                "success" => true,
                "message" => "Application submitted successfully"
            ]);

        } catch (Exception $e) {

            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Failed to process application"
            ]);
        }
    }

    public function track() {

        try {

            $data = json_decode(file_get_contents("php://input"), true);
            $applicantEmail = $data['applicantEmail'] ?? null;

            if (!$applicantEmail) {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => "Applicant Email is required"
                ]);
                return;
            }

            $mailService = new MailService();
            $mailService->sendTrackEmail($applicantEmail);

            echo json_encode([
                "success" => true,
                "message" => "Track request sent successfully"
            ]);

        } catch (Exception $e) {

            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Failed to process track request"
            ]);
        }
    }
}