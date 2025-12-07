<?php
// Update these credentials to match your local MySQL setup
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'student_management';
const DB_USER = 'root';
const DB_PASS = '';

function get_db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = mysqli_init();
        $conn->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
        $conn->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int)DB_PORT);
        if ($conn->connect_errno) {
            send_json(['error' => 'DB connection failed'], 500);
            exit;
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

function send_json($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    // Basic CORS for local dev
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    echo json_encode($data);
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function validate_student(array $input, bool $partial = false): array {
    $errors = [];
    $fields = ['name', 'email', 'course', 'phone'];
    if (!$partial) {
        foreach ($fields as $f) {
            if (!isset($input[$f]) || trim((string)$input[$f]) === '') {
                $errors[$f] = ucfirst($f) . ' is required';
            }
        }
    }
    if (isset($input['email']) && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email';
    }
    if (isset($input['phone'])) {
        $digits = preg_replace('/\D+/', '', (string)$input['phone']);
        if ($digits === '' || strlen($digits) < 7) {
            $errors['phone'] = 'Invalid phone';
        }
    }
    return $errors;
}
