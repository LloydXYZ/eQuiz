<?php
// Set headers for CORS and JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE, PUT');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Disable Caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Turn off display errors (logs only)
ini_set('display_errors', 0);
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();

// Database Connection
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'equiz_db');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// --- UTILITY ---
function respond($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data);
    exit();
}

function isAuthenticated()
{
    return isset($_SESSION['user']);
}

function getCurrentUser()
{
    return isAuthenticated() ? $_SESSION['user'] : null;
}

// --- ROUTER ---
$method = $_SERVER['REQUEST_METHOD'];
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path_parts = explode('/', trim($request_uri, '/'));
$resource = end($path_parts);
$input = json_decode(file_get_contents('php://input'), true);

switch ($resource) {
    case 'auth':
        if ($input && $method === 'POST') {
            if ($input['action'] === 'signin') {
                $email = $conn->real_escape_string($input['email']);
                $password = $conn->real_escape_string($input['password']);
                $sql = "SELECT uid, email, displayName, role FROM users WHERE email = '$email' AND password = '$password'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    $user['uid'] = (string) $user['uid'];
                    $_SESSION['user'] = $user;
                    respond(['user' => $user]);
                } else {
                    respond(['error' => 'Invalid credentials'], 401);
                }
            } elseif ($input['action'] === 'signup') {
                $email = $conn->real_escape_string($input['email']);
                $password = $conn->real_escape_string($input['password']);
                $displayName = $conn->real_escape_string($input['displayName']);
                $role = 'student'; // Force student role

                $check = $conn->query("SELECT uid FROM users WHERE email = '$email'");
                if ($check->num_rows > 0)
                    respond(['error' => 'Email already exists'], 409);

                $sql = "INSERT INTO users (email, password, displayName, role) VALUES ('$email', '$password', '$displayName', '$role')";
                if ($conn->query($sql))
                    respond(['message' => 'Account created']);
                else
                    respond(['error' => 'Signup failed'], 500);
            } elseif ($input['action'] === 'signout') {
                session_destroy();
                respond(['message' => 'Signed out']);
            }
        }
        break;

    case 'users':
        if ($method === 'GET' && isset($_GET['role']) && $_GET['role'] === 'student') {
            $result = $conn->query("SELECT uid, email, displayName, createdAt FROM users WHERE role = 'student'");
            $students = [];
            while ($row = $result->fetch_assoc()) {
                $row['uid'] = (string) $row['uid'];
                $students[] = $row;
            }
            respond($students);
        }
        break;

    case 'quizzes':
        if (!isAuthenticated())
            respond(['error' => 'Unauthorized'], 401);

        if ($method === 'GET') {
            if (isset($_GET['action']) && $_GET['action'] === 'available') {
                $result = $conn->query("SELECT * FROM quizzes WHERE status = 'active'");
                $quizzes = [];
                while ($row = $result->fetch_assoc()) {
                    $row['id'] = (string) $row['id'];
                    $quizzes[] = $row;
                }
                respond($quizzes);
            } elseif (isset($_GET['action']) && $_GET['action'] === 'instructor') {
                $instructorId = isset($_GET['instructorId']) ? $conn->real_escape_string($_GET['instructorId']) : getCurrentUser()['uid'];
                $result = $conn->query("SELECT * FROM quizzes WHERE instructorId = '$instructorId'");
                $quizzes = [];
                while ($row = $result->fetch_assoc()) {
                    $row['id'] = (string) $row['id'];
                    $quizzes[] = $row;
                }
                respond($quizzes);
            } elseif (isset($_GET['quizId'])) {
                $quizId = $conn->real_escape_string($_GET['quizId']);
                $quiz = $conn->query("SELECT * FROM quizzes WHERE id = '$quizId'")->fetch_assoc();
                if ($quiz) {
                    $quiz['id'] = (string) $quiz['id'];
                    $qRes = $conn->query("SELECT * FROM questions WHERE quizId = '$quizId' ORDER BY questionIdInQuiz");
                    $questions = [];
                    while ($qRow = $qRes->fetch_assoc()) {
                        if ($qRow['type'] === 'multiple')
                            $qRow['options'] = json_decode($qRow['options']);
                        $questions[] = $qRow;
                    }
                    $quiz['questionsList'] = $questions;
                    respond($quiz);
                } else
                    respond(['error' => 'Not found'], 404);
            }
        } elseif ($method === 'POST') {
            // ... (Instructor Quiz Creation logic remains mostly same, simplified for brevity but functionally identical) ...
            if ($input['action'] === 'create') {
                $u = getCurrentUser();
                $d = $input['data'];
                $sql = "INSERT INTO quizzes (title, description, instructorId, instructorName, timeType, timeLimit, scoreRelease, viewAnswers, randomize, status) 
                        VALUES ('{$d['title']}', '{$d['description']}', '{$u['uid']}', '{$u['displayName']}', '{$d['timeType']}', '{$d['timeLimit']}', '{$d['scoreRelease']}', '{$d['viewAnswers']}', '{$d['randomize']}', 'draft')";
                if ($conn->query($sql))
                    respond(['id' => (string) $conn->insert_id]);
            } elseif ($input['action'] === 'add_question') {
                $q = $input['question'];
                $opts = isset($q['options']) ? json_encode($q['options']) : NULL;
                $qid = $input['quizId'];
                // Generate safe ID
                $count = $conn->query("SELECT COUNT(*) as c FROM questions WHERE quizId = '$qid'")->fetch_assoc()['c'];
                $qIdInQuiz = $qid . '-q' . ($count + 1);

                $sql = "INSERT INTO questions (quizId, questionIdInQuiz, text, type, options, correctAnswer, points)
                        VALUES ('$qid', '$qIdInQuiz', '{$q['text']}', '{$q['type']}', '$opts', '{$q['correctAnswer']}', '{$q['points']}')";
                if ($conn->query($sql)) {
                    $conn->query("UPDATE quizzes SET questionsCount = questionsCount + 1 WHERE id = '$qid'");
                    respond(['message' => 'Added']);
                }
            } elseif ($input['action'] === 'toggle_status') {
                $conn->query("UPDATE quizzes SET status = '{$input['status']}' WHERE id = '{$input['quizId']}'");
                respond(['message' => 'Updated']);
            } elseif ($input['action'] === 'save_editor') {
                // Delete old questions, re-insert new ones (Simplified logic as per previous correct version)
                $qid = $input['quizId'];
                $d = $input['updates'];
                $conn->query("UPDATE quizzes SET title='{$d['title']}', description='{$d['description']}', scoreRelease='{$d['scoreRelease']}', viewAnswers='{$d['viewAnswers']}', randomize='{$d['randomize']}' WHERE id='$qid'");
                $conn->query("DELETE FROM questions WHERE quizId='$qid'");
                $count = 0;
                foreach ($input['newQuestionsList'] as $i => $q) {
                    $opts = isset($q['options']) ? json_encode($q['options']) : NULL;
                    $qIdInQuiz = $qid . '-q' . ($i + 1);
                    $conn->query("INSERT INTO questions (quizId, questionIdInQuiz, text, type, options, correctAnswer, points) VALUES ('$qid', '$qIdInQuiz', '{$q['text']}', '{$q['type']}', '$opts', '{$q['correctAnswer']}', '{$q['points']}')");
                    $count++;
                }
                $conn->query("UPDATE quizzes SET questionsCount = $count WHERE id='$qid'");
                respond(['message' => 'Saved']);
            }
        } elseif ($method === 'DELETE') {
            $qid = $conn->real_escape_string($input['quizId']);
            $conn->query("DELETE FROM questions WHERE quizId='$qid'");
            $conn->query("DELETE FROM scores WHERE quizId='$qid'");
            $conn->query("DELETE FROM quizzes WHERE id='$qid'");
            respond(['message' => 'Deleted']);
        }
        break;

    case 'scores':
        if (!isAuthenticated())
            respond(['error' => 'Unauthorized'], 401);

        if ($method === 'GET') {
            if (isset($_GET['studentId'])) {
                $sid = $conn->real_escape_string($_GET['studentId']);
                // JOIN to get quiz details, robustly handling deleted quizzes via LEFT JOIN
                $sql = "SELECT s.*, q.title as quizTitleFromQuiz, q.viewAnswers 
                        FROM scores s 
                        LEFT JOIN quizzes q ON s.quizId = q.id 
                        WHERE s.studentId = '$sid' 
                        ORDER BY s.submittedAt DESC";
                $result = $conn->query($sql);
                $scores = [];
                while ($row = $result->fetch_assoc()) {
                    $row['quizId'] = (string) $row['quizId']; // Ensure string for JS comparison
                    $scores[] = $row;
                }
                respond($scores);
            } elseif (isset($_GET['quizId'])) {
                $qid = $conn->real_escape_string($_GET['quizId']);
                $sql = "SELECT s.*, u.displayName as studentName FROM scores s 
                        JOIN users u ON s.studentId = u.uid 
                        WHERE s.quizId = '$qid'";
                $result = $conn->query($sql);
                $scores = [];
                while ($row = $result->fetch_assoc()) {
                    $row['studentAnswers'] = json_decode($row['studentAnswers'], true);
                    $scores[] = $row;
                }
                respond($scores);
            } elseif (isset($_GET['scoreId'])) {
                $sid = $conn->real_escape_string($_GET['scoreId']);
                $score = $conn->query("SELECT * FROM scores WHERE id='$sid'")->fetch_assoc();
                if ($score) {
                    $score['studentAnswers'] = json_decode($score['studentAnswers'], true);
                    respond($score);
                } else
                    respond(['error' => 'Not found'], 404);
            }
        } elseif ($method === 'POST') {
            if ($input['action'] === 'submit') {
                $u = getCurrentUser();
                $d = $input['data'];
                $qid = $conn->real_escape_string($d['quizId']);

                // --- STRICT 1 TAKE CHECK ---
                $check = $conn->query("SELECT id FROM scores WHERE studentId = '{$u['uid']}' AND quizId = '$qid'");
                if ($check->num_rows > 0) {
                    respond(['error' => 'You have already submitted this quiz.'], 403);
                }

                $ans = $conn->real_escape_string(json_encode($d['studentAnswers']));
                $sql = "INSERT INTO scores (studentId, quizId, quizTitle, score, total, releaseStatus, studentAnswers) 
                        VALUES ('{$u['uid']}', '$qid', '{$d['quizTitle']}', '{$d['score']}', '{$d['total']}', '{$d['releaseStatus']}', '$ans')";

                if ($conn->query($sql))
                    respond(['message' => 'Submitted']);
                else
                    respond(['error' => 'Failed'], 500);

            } elseif ($input['action'] === 'update') {
                $sid = $input['scoreId'];
                $u = $input['updates'];
                $sql = "UPDATE scores SET releaseStatus = '{$u['releaseStatus']}'";
                if (isset($u['score']))
                    $sql .= ", score = '{$u['score']}'";
                $sql .= " WHERE id = '$sid'";
                if ($conn->query($sql))
                    respond(['message' => 'Updated']);
            } elseif ($input['action'] === 'reset') {
                $conn->query("DELETE FROM scores WHERE studentId='{$input['studentId']}' AND quizId='{$input['quizId']}'");
                respond(['success' => true, 'count' => $conn->affected_rows]);
            }
        }
        break;

    default:
        respond(['error' => 'Invalid'], 404);
}
$conn->close();
?>