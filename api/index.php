<?php

require_once __DIR__ . '/middlewares/JsonMiddleware.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Patient.php';
require_once __DIR__ . '/controllers/PatientController.php';
require_once __DIR__ . '/helpers/Response.php';

// Apply middleware
JsonMiddleware::handle();

// Database connection
$database = new Database();
$db = $database->connect();

// Model
$patientModel = new Patient($db);

// Controller
$controller = new PatientController($patientModel);

// Request method
$method = $_SERVER['REQUEST_METHOD'];

// URL request
$request = isset($_GET['request'])
    ? trim($_GET['request'], '/')
    : '';

$requestParts = explode('/', $request);

// Routes
if ($requestParts[0] === 'patients') {

    // GET /patients
    if ($method === 'GET' && count($requestParts) === 1) {

        $controller->index();
    }

    // GET /patients/{id}
    elseif ($method === 'GET' && count($requestParts) === 2) {

        $controller->show($requestParts[1]);
    }

    // POST /patients
    elseif ($method === 'POST' && count($requestParts) === 1) {

        $controller->store();
    }

    // PUT /patients/{id}
    elseif ($method === 'PUT' && count($requestParts) === 2) {

        $controller->update($requestParts[1]);
    }

    // DELETE /patients/{id}
    elseif ($method === 'DELETE' && count($requestParts) === 2) {

        $controller->destroy($requestParts[1]);
    }

    else {

        Response::send(
            404,
            false,
            "Invalid endpoint."
        );
    }

} else {

    Response::send(
        404,
        false,
        "Route not found."
    );
}