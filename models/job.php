<?php

require_once __DIR__ . "/../config/Database.php";

class Job {

    private $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function getAll() {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM Job ORDER BY createdAt DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM Job WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {

        // Step 1: Insert with TEMP jobId
        $stmt = $this->pdo->prepare("
            INSERT INTO Job (
                jobId, title, location, type, category, department,
                experience, description, status, postedDate, closeDate
            ) VALUES (
                'TEMP', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([
            $data['title'],
            $data['location'],
            $data['type'],
            $data['category'],
            $data['department'],
            $data['experience'],
            $data['description'],
            $data['status'],
            $data['postedDate'],
            $data['closeDate']
        ]);

        $id = $this->pdo->lastInsertId();

        // Step 2: Format jobId like Node (padStart 3)
        $formattedJobId = str_pad($id, 3, "0", STR_PAD_LEFT);

        // Step 3: Update same record
        $updateStmt = $this->pdo->prepare(
            "UPDATE Job SET jobId = ? WHERE id = ?"
        );
        $updateStmt->execute([$formattedJobId, $id]);

        return $this->getById($id);
    }

    public function update($id, $data) {

        $fields = [];
        $values = [];

        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $values[] = $value;
        }

        $values[] = $id;

        $sql = "UPDATE Job SET " . implode(", ", $fields) . " WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);

        return $this->getById($id);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM Job WHERE id = ?"
        );
        $stmt->execute([$id]);
    }


    public function getByJobId($jobId) {

    $stmt = $this->pdo->prepare(
        "SELECT * FROM Job WHERE jobId = ?"
    );

    $stmt->execute([$jobId]);

    return $stmt->fetch();
}

}