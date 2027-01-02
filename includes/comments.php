
<?php
session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/database.php';

// ======================================
// JSON RESPONSE FUNCTIONS
// ======================================

function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function fail($message, $status = 400) {
    respond([
        'success' => false,
        'message' => $message
    ], $status);
}

// ======================================
// FORMAT COMMENT INFORMATION
// ======================================


function formatComment($row, $userId) {
    $mine = (int)$row['user_id'] === (int)$userId;

    $name = trim($row['username']);
    $parts = preg_split('/\s+/', $name);

    $initials = strtoupper(substr($parts[0], 0, 1));

if (count($parts) > 1) {
    $initials .= strtoupper(substr(end($parts), 0, 1));
} else {
    $initials .= strtoupper(substr($name, 1, 1));
}

    return [
        'id'         => (int)$row['comment_id'],
        'author'     => $name,
        'initials'   => $initials,
        'comment'    => $row['content'],
        'date'       => $row['created_at'],
        'can_edit'   => $mine,
        'can_delete' => $mine
    ];
}


// ======================================
// GET SESSION AND NOTICE ID
// ======================================

$userId = (int)($_SESSION['user_id'] ?? 0);
$noticeId = (int)($_GET['notice_id'] ?? 0);

if ($noticeId < 1) {
    fail('Missing notice ID.', 400);
}

// ======================================
// COMMON COMMENT QUERY
// ======================================

$select = "
    SELECT
        c.comment_id,
        c.user_id,
        c.content,
        c.created_at,
        u.username
    FROM comments c
    JOIN users u ON u.user_id = c.user_id
";

// ======================================
// GET: LOAD COMMENTS
// ======================================

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $stmt = $pdo->prepare("
        SELECT notice_id
        FROM notices
        WHERE notice_id = ?
    ");

    $stmt->execute([$noticeId]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        fail('Notice not found.', 404);
    }

    $stmt = $pdo->prepare("
        $select
        WHERE c.notice_id = ?
        AND c.status = 'approved'
        ORDER BY c.created_at ASC, c.comment_id ASC
    ");

    $stmt->execute([$noticeId]);

    $comments = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $comments[] = formatComment($row, $userId);
    }

    respond([
        'success' => true,
        'comments' => $comments
    ]);
}

// ======================================
// ONLY ALLOW POST FOR OTHER ACTIONS
// ======================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail('Method not allowed.', 405);
}

// ======================================
// CHECK USER LOGIN
// ======================================

if ($userId < 1) {
    fail('Please log in first.', 401);
}

// ======================================
// CSRF TOKEN VALIDATION
// ======================================

$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    fail('Your session expired. Refresh the page.', 403);
}

// ======================================
// READ JSON INPUT
// ======================================

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    fail('Invalid request data.', 400);
}

$action = $input['action'] ?? '';
$text = trim((string)($input['comment'] ?? ''));
$id = (int)($input['id'] ?? 0);

// ======================================
// VALIDATE COMMENT
// ======================================

if ($action === 'create' || $action === 'update') {

    if ($text === '') {
        fail('Comment cannot be empty.', 422);
    }

    if (strlen($text) > 2000) {
        fail('Comment is too long.', 422);
    }
}

// ======================================
// CREATE: POST NEW COMMENT
// ======================================

if ($action === 'create') {

    $stmt = $pdo->prepare("
        SELECT notice_id
        FROM notices
        WHERE notice_id = ?
    ");

    $stmt->execute([$noticeId]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        fail('Notice not found.', 404);
    }

    $stmt = $pdo->prepare("
        INSERT INTO comments
        (notice_id, user_id, content)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $noticeId,
        $userId,
        $text
    ]);

    $newId = $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        $select
        WHERE c.comment_id = ?
        AND c.notice_id = ?
    ");

    $stmt->execute([
        $newId,
        $noticeId
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        fail('Unable to retrieve the new comment.', 500);
    }

    respond([
        'success' => true,
        'message' => 'Comment posted.',
        'comment' => formatComment($row, $userId)
    ]);
}

// ======================================
// UPDATE: EDIT EXISTING COMMENT
// ======================================

if ($action === 'update') {

    if ($id < 1) {
        fail('Invalid comment ID.', 400);
    }

    $stmt = $pdo->prepare("
        UPDATE comments
        SET content = ?
        WHERE comment_id = ?
        AND notice_id = ?
        AND user_id = ?
        AND status = 'approved'
    ");

    $stmt->execute([
        $text,
        $id,
        $noticeId,
        $userId
    ]);

    if ($stmt->rowCount() === 0) {

        // Check whether the comment exists and belongs to the user.
        $check = $pdo->prepare("
            SELECT comment_id, content
            FROM comments
            WHERE comment_id = ?
            AND notice_id = ?
            AND user_id = ?
        ");

        $check->execute([
            $id,
            $noticeId,
            $userId
        ]);

        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if (!$existing) {
            fail('You cannot edit this comment.', 403);
        }
    }

    $stmt = $pdo->prepare("
        $select
        WHERE c.comment_id = ?
        AND c.notice_id = ?
    ");

    $stmt->execute([
        $id,
        $noticeId
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        fail('Comment not found.', 404);
    }

    respond([
        'success' => true,
        'message' => 'Comment updated.',
        'comment' => formatComment($row, $userId)
    ]);
}

// ======================================
// DELETE: REMOVE EXISTING COMMENT
// ======================================

if ($action === 'delete') {

    if ($id < 1) {
        fail('Invalid comment ID.', 400);
    }

    $stmt = $pdo->prepare("
        DELETE FROM comments
        WHERE comment_id = ?
        AND notice_id = ?
        AND user_id = ?
    ");

    $stmt->execute([
        $id,
        $noticeId,
        $userId
    ]);

    if ($stmt->rowCount() === 0) {
        fail('You cannot delete this comment.', 403);
    }

    respond([
        'success' => true,
        'message' => 'Comment deleted.'
    ]);
}

// ======================================
// UNKNOWN ACTION
// ======================================

fail('Unknown action.', 400);

