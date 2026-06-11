<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

error_reporting(E_ALL);

header('Content-Type: application/json');

require_once 'controllers/StudentsController.php';


$method = $_SERVER['REQUEST_METHOD'];

$input  = json_decode(file_get_contents('php://input'), true) ?? [];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/CleanTemplateOJT/api';

$pathInfo = substr($uri, strlen($base));

$pathInfo = trim($pathInfo, '/');

$segments = explode('/', $pathInfo);

$resource = '';
if (!empty($segments[0]) && strpos($segments[0], '.php') === false) {
    $resource = $segments[0];
} elseif (!empty($segments[1])) {
    $resource = $segments[1];
}

switch ($resource) {

    case 'students':
            if ($method === 'GET') {
                $controller = new StudentsController();
                if (isset($segments[2])) {
                    $response = $controller->getStudentById($segments[2]);
                } else {
                $response = $controller->getStudents();
                }
            } else {
                http_response_code(405);
                $response = ['status' => 'error', 'message' => 
                'Invalid request method for /students. Please use GET.'];
            }
            break;

    case 'add-student':
        if ($method === 'POST') {
            $controller = new StudentsController();
            $response = $controller->addStudent($input);
        } else {
            http_response_code(405);
            $response = ['status' => 'error', 'message' => 'Invalid request method for /add-student. Please use POST.'];
        }
        break;


    case 'edit-student':
            $controller = new StudentsController();
            if ($method === 'POST') {
                $response = $controller->editStudent($input);
            } else {
                http_response_code(405);
                $response = ['status' => 'error', 'message' => 'Invalid request method for /edit-student. Please use POST.'];
            }
        break;

    case 'delete-student':
            $controller = new StudentsController();
            if ($method === 'POST') {
                $response = $controller->deleteStudent($input['id']);
            } else {
                http_response_code(405);
                $response = ['status' => 'error', 'message' => 'Invalid request method for /delete-student. Please use POST.'];
            }
        break;

    default:
        http_response_code(404);
        $response = [
            'status' => 'error',
            'message' => 'Resource not found. Use /register, /login, or /student.'
        ];
        break;
}

echo json_encode($response);
