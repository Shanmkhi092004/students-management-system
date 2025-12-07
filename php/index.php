<?php
require_once __DIR__ . '/config.php';

// Handle preflight CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    send_json(['ok' => true], 200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');

// Simple router for /students and /students/{id}
if (preg_match('#^/students(?:/(\d+))?$#', $uri, $matches)) {
    $id = isset($matches[1]) ? (int)$matches[1] : null;
    switch ($method) {
        case 'GET':
            if ($id === null) {
                list_students();
            } else {
                get_student($id);
            }
            break;
        case 'POST':
            create_student();
            break;
        case 'PUT':
            if ($id === null) { send_json(['error' => 'ID required'], 400); break; }
            update_student($id);
            break;
        case 'DELETE':
            if ($id === null) { send_json(['error' => 'ID required'], 400); break; }
            delete_student($id);
            break;
        default:
            send_json(['error' => 'Method not allowed'], 405);
    }
} else {
    send_json(['message' => 'Student Management API', 'routes' => ['/students', '/students/{id}']], 200);
}

function list_students(): void {
    $db = get_db();
    $sql = 'SELECT id, name, email, course, phone, created_at FROM students ORDER BY id ASC';
    $res = $db->query($sql);
    if (!$res) { send_json(['error' => 'Database error'], 500); return; }
    $rows = [];
    while ($row = $res->fetch_assoc()) { $rows[] = $row; }
    send_json($rows);
}

function get_student(int $id): void {
    $db = get_db();
    $stmt = $db->prepare('SELECT id, name, email, course, phone, created_at FROM students WHERE id = ?');
    if (!$stmt) { send_json(['error' => 'Database error'], 500); return; }
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    if (!$row) { send_json(['error' => 'Not found'], 404); return; }
    send_json($row);
}

function create_student(): void {
    $input = read_json_body();
    $errors = validate_student($input);
    if ($errors) { send_json(['errors' => $errors], 422); return; }
    $db = get_db();
    $stmt = $db->prepare('INSERT INTO students (name, email, course, phone) VALUES (?, ?, ?, ?)');
    if (!$stmt) { send_json(['error' => 'Database error'], 500); return; }
    $name = trim($input['name']);
    $email = strtolower(trim($input['email']));
    $course = trim($input['course']);
    $phone = trim($input['phone']);
    $stmt->bind_param('ssss', $name, $email, $course, $phone);
    if (!$stmt->execute()) {
        if ($db->errno === 1062) { // duplicate key
            send_json(['error' => 'Email already exists'], 409);
            return;
        }
        send_json(['error' => 'Database error'], 500);
        return;
    }
    $id = (int)$db->insert_id;
    get_student($id);
}

function update_student(int $id): void {
    $input = read_json_body();
    $errors = validate_student($input, true);
    if ($errors) { send_json(['errors' => $errors], 422); return; }
    $db = get_db();
    // Ensure exists
    $exists = $db->prepare('SELECT id FROM students WHERE id = ?');
    if (!$exists) { send_json(['error' => 'Database error'], 500); return; }
    $exists->bind_param('i', $id);
    $exists->execute();
    $res = $exists->get_result();
    if (!$res->fetch_assoc()) { send_json(['error' => 'Not found'], 404); return; }

    // Build dynamic update
    $fields = [];
    $params = [];
    $types = '';
    foreach (['name','email','course','phone'] as $f) {
        if (isset($input[$f])) {
            $fields[] = "$f = ?";
            $val = $f === 'email' ? strtolower(trim($input[$f])) : trim($input[$f]);
            $params[] = $val;
            $types .= 's';
        }
    }
    if (empty($fields)) { send_json(['error' => 'No fields to update'], 400); return; }
    $params[] = $id;
    $types .= 'i';
    $sql = 'UPDATE students SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $db->prepare($sql);
    if (!$stmt) { send_json(['error' => 'Database error'], 500); return; }
    $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) {
        if ($db->errno === 1062) { send_json(['error' => 'Email already exists'], 409); return; }
        send_json(['error' => 'Database error'], 500); return;
    }
    get_student($id);
}

function delete_student(int $id): void {
    $db = get_db();
    $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
    if (!$stmt) { send_json(['error' => 'Database error'], 500); return; }
    $stmt->bind_param('i', $id);
    $stmt->execute();
    if ($stmt->affected_rows === 0) { send_json(['error' => 'Not found'], 404); return; }
    send_json(['deleted' => $id]);
}
