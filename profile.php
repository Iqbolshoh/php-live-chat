<?php
session_start();
header('Content-Type: application/json');

// Pure backend endpoint — the profile UI itself lives in index.php's modals.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

include 'db.php';
$db = new Database();

if (!isset($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
    exit;
}

$currentUser = $_SESSION['user'];

// --- HANDLE PROFILE NAME UPDATE ---
if (isset($_POST['update_profile'])) {
    $newName = trim($_POST['name'] ?? '');

    if (empty($newName)) {
        echo json_encode(['success' => false, 'message' => 'Name cannot be empty']);
        exit;
    }

    if (mb_strlen($newName) > 50) {
        echo json_encode(['success' => false, 'message' => 'Name must be at most 50 characters']);
        exit;
    }

    try {
        $db->update('users', ['name' => $newName], 'id = ?', [$currentUser['id']]);
        $_SESSION['user']['name'] = $newName;

        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Could not update the profile']);
        exit;
    }
}

// --- HANDLE PASSWORD UPDATE ---
if (isset($_POST['update_password'])) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        echo json_encode(['success' => false, 'message' => 'All password fields are required']);
        exit;
    }

    if (strlen($newPassword) < 8) {
        echo json_encode(['success' => false, 'message' => 'New password must be at least 8 characters long']);
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'New passwords do not match']);
        exit;
    }

    $userRecord = $db->select('users', 'password', 'id = ?', [$currentUser['id']]);

    if (empty($userRecord) || !password_verify($currentPassword, $userRecord[0]['password'])) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
        exit;
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    try {
        $db->update('users', ['password' => $hashedPassword], 'id = ?', [$currentUser['id']]);
        echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Could not update the password']);
        exit;
    }
}

// --- HANDLE AVATAR UPDATE ---
if (isset($_POST['update_avatar'])) {
    $maxAvatarSize = 3 * 1024 * 1024;

    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Image upload failed']);
        exit;
    }

    $uploadedFile = $_FILES['avatar'];

    if ($uploadedFile['size'] > $maxAvatarSize) {
        echo json_encode(['success' => false, 'message' => 'Image size must not exceed 3 MB']);
        exit;
    }

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $uploadedFile['tmp_name']);
    finfo_close($fileInfo);

    $allowedImageMimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedImageMimeTypes[$mimeType])) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, PNG or WEBP images are allowed']);
        exit;
    }

    $uploadDir = 'uploads/avatars/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        echo json_encode(['success' => false, 'message' => 'Could not create the upload directory']);
        exit;
    }

    $extension = $allowedImageMimeTypes[$mimeType];
    $storedFileName = 'avatar_' . $currentUser['id'] . '_' . uniqid('', true) . '.' . $extension;
    $destinationPath = $uploadDir . $storedFileName;

    if (!move_uploaded_file($uploadedFile['tmp_name'], $destinationPath)) {
        echo json_encode(['success' => false, 'message' => 'Could not save the file']);
        exit;
    }

    // Remove the previous avatar file, if any, now that the new one is saved
    $previousAvatarPath = $db->select('users', 'avatar', 'id = ?', [$currentUser['id']])[0]['avatar'] ?? null;

    try {
        $db->update('users', ['avatar' => $destinationPath], 'id = ?', [$currentUser['id']]);
        $_SESSION['user']['avatar'] = $destinationPath;

        if ($previousAvatarPath && is_file($previousAvatarPath)) {
            unlink($previousAvatarPath);
        }

        echo json_encode(['success' => true, 'message' => 'Avatar updated', 'avatar' => $destinationPath]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Could not save the avatar']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Unknown action']);
