<?php

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/XML.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../helpers/XMLRequest.php';

class StudentController {

    private $student;
    private $format;

    public function __construct() {
        global $conn;
        $this->student = new Student($conn);
        $this->format = $_GET['format'] ?? 'json';
    }

    public function index() {
        $result = $this->student->getAll();

        $data = [];
        while ($row = $result->fetch_assoc()) { $data[] = $row; }

        Response::send($data, 200, $this->format);
    }

    public function show($id) {
        $result = $this->student->getById($id);

        if ($result->num_rows === 0) {
            Response::send(["message" => "Student not found"], 404, $this->format);
        }

        Response::send($result->fetch_assoc(), 200, $this->format);
    }

public function store() {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $raw = file_get_contents("php://input");

    // XML INPUT
    if (strpos($contentType, 'xml') !== false) {
        $input = XMLRequest::parse();

        if ($input === null) {
            Response::send(["error" => "Invalid XML format"], 400, $this->format);
        }
    }
    // JSON INPUT
    else if (strpos($contentType, 'json') !== false) {
        $input = json_decode($raw, true);

        if (!is_array($input)) {
            Response::send(["error" => "Invalid JSON format"], 400, $this->format);
        }
    }
    // FORM-DATA / X-WWW-FORM-URLENCODED
    else {
        $input = $_POST; // still works for form-data
    }

    // Validation
    if (!isset($input['full_name']) || trim($input['full_name']) === '') {
        Response::send(["error" => "full_name is required"], 400, $this->format);
    }

    $this->student->create($input);
    Response::send(["message" => "Student added successfully"], 201, $this->format);
}


public function update($id) {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $raw = file_get_contents("php://input");

    // XML INPUT
    if (strpos($contentType, 'xml') !== false) {
        $input = XMLRequest::parse();

        if ($input === null) {
            Response::send(["error" => "Invalid XML format"], 400, $this->format);
        }
    }
    // JSON INPUT
    else if (strpos($contentType, 'json') !== false) {
        $input = json_decode($raw, true);

        if (!is_array($input)) {
            Response::send(["error" => "Invalid JSON format"], 400, $this->format);
        }
    }
    // URL-ENCODED INPUT
    else {
        parse_str($raw, $input);
    }

    // Make sure full_name is still provided
    if (!isset($input['full_name']) || trim($input['full_name']) === '') {
        Response::send(["error" => "full_name is required"], 400, $this->format);
    }

    $this->student->update($id, $input);
    Response::send(["message" => "Student updated"], 200, $this->format);
}


    public function delete($id) {
        $this->student->delete($id);
        Response::send(["message" => "Student deleted"], 200, $this->format);
    }
}
