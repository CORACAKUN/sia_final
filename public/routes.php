<?php

// echo "ROUTES FILE IS RUNNING<br>";

require_once __DIR__ . '/../controllers/StudentController.php';

$method = $_SERVER['REQUEST_METHOD'];

// Extract only the LAST part of the URL (students or students/1)
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments = explode('/', $path);

// Find last segment(s)
$last = end($segments);          // could be 'students' or an ID
$secondLast = prev($segments);   // could be 'students'

// Controller
$controller = new StudentController();

// ROUTES:

// GET /students
if ($method === "GET" && $last === "students") {
    $controller->index();
}

// GET /students/{id}
if ($method === "GET" && is_numeric($last) && $secondLast === "students") {
    $controller->show($last);
}

// POST /students
if ($method === "POST" && $last === "students") {
    $controller->store();
}

// PUT /students/{id}
if ($method === "PUT" && is_numeric($last) && $secondLast === "students") {
    $controller->update($last);
}

// DELETE /students/{id}
if ($method === "DELETE" && is_numeric($last) && $secondLast === "students") {
    $controller->delete($last);
}
