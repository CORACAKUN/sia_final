<?php

class Student {

    private $conn;
    private $table = "students";

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET ALL
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} WHERE archived = 0";
        return $this->conn->query($sql);
    }

    // GET BY ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ? AND archived = 0");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    // CREATE
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (full_name, rfid_tag, section_id, lms_student_id, email)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssiss",
            $data['full_name'],
            $data['rfid_tag'],
            $data['section_id'],
            $data['lms_student_id'],
            $data['email']
        );

        return $stmt->execute();
    }

    // UPDATE
    public function update($id, $data) {
        $sql = "UPDATE {$this->table}
                SET full_name=?, rfid_tag=?, section_id=?, lms_student_id=?, email=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssissi",
            $data['full_name'],
            $data['rfid_tag'],
            $data['section_id'],
            $data['lms_student_id'],
            $data['email'],
            $id
        );

        return $stmt->execute();
    }

    // DELETE (soft delete)
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET archived = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
