<?php
// JSON endpoint for the comments on one notice.
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/database.php';

function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function fail($message, $status) {
    respond(['success' => false, 'message' => $message], $status);
}

function formatComment($row, $userId) {
    $mine = (int) $row['user_id'] === (int) $userId;
    return [
        'id'         => (int) $row['comment_id'],
        'author'     => $row['username'],
        'comment'    => $row['content'],
        'date'       => $row['created_at'],
        'can_edit'   => $mine,
        'can_delete' => $mine,
    ];
}

$userId   = (int) ($_SESSION['user_id'] ?? 0);
$noticeId = (int) ($_GET['notice_id'] ?? 0);

if ($noticeId < 1) {
    fail('Missing notice ID.', 400);
}

$select = "SELECT c.comment_id, c.user_id, c.content, c.created_at, u.username
           FROM comments c
           JOIN users u ON u.user_id = c.user_id";

// LIST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("$select WHERE c.notice_id = ? AND c.status = 'approved'
                            ORDER BY c.created_at, c.comment_id");
    $stmt->bind_param('i', $noticeId);
    $stmt->execute();
    $result = $stmt->get_result();

    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = formatComment($row, $userId);
    }
    respond(['success' => true, 'comments' => $comments]);
}

// CREATE / UPDATE / DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail('Method not allowed.', 405);
}
if ($userId < 1) {
    fail('Please log in first.', 401);
}
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    fail('Your session expired. Refresh the page.', 403);
}

$input  = json_decode(file_get_contents('php://input'), true) ?: [];
$action = $input['action'] ?? '';
$text   = trim((string) ($input['comment'] ?? ''));
$id     = (int) ($input['id'] ?? 0);

if ($action === 'create' || $action === 'update') {
    if ($text === '') {
        fail('Comment cannot be empty.', 422);
    }
    if (strlen($text) > 4000) {
        fail('Comment is too long.', 422);
    }
}

if ($action === 'create') {
    $stmt = $conn->prepare("SELECT notice_id FROM notices WHERE notice_id = ?");
    $stmt->bind_param('i', $noticeId);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        fail('Notice not found.', 404);
    }

    $stmt = $conn->prepare("INSERT INTO comments (notice_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param('iis', $noticeId, $userId, $text);
    $stmt->execute();
    $newId = $conn->insert_id;

    $stmt = $conn->prepare("$select WHERE c.comment_id = ?");
    $stmt->bind_param('i', $newId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    respond(['success' => true, 'message' => 'Comment posted.',
             'comment' => formatComment($row, $userId)]);
}

if ($action === 'update' || $action === 'delete') {
    // Only the author may change a comment.
    $stmt = $conn->prepare("SELECT comment_id FROM comments
                            WHERE comment_id = ? AND notice_id = ? AND user_id = ?");
    $stmt->bind_param('iii', $id, $noticeId, $userId);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        fail('You cannot change this comment.', 403);
    }

    if ($action === 'update') {
        $stmt = $conn->prepare("UPDATE comments SET content = ? WHERE comment_id = ?");
        $stmt->bind_param('si', $text, $id);
        $stmt->execute();
        respond(['success' => true, 'message' => 'Comment updated.',
                 'comment' => ['id' => $id, 'comment' => $text]]);
    }

    $stmt = $conn->prepare("DELETE FROM comments WHERE comment_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    respond(['success' => true, 'message' => 'Comment deleted.']);
}

fail('Unknown action.', 400);
