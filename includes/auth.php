<?php
declare(strict_types=1);

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['user_id'],
        'username' => (string) ($_SESSION['username'] ?? ''),
        'display_name' => (string) ($_SESSION['display_name'] ?? ''),
    ];
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        $isApi = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false
            || (isset($_SERVER['HTTP_ACCEPT']) && str_contains((string) $_SERVER['HTTP_ACCEPT'], 'application/json'));

        if ($isApi) {
            jsonResponse(['success' => false, 'message' => t('api_auth_required')], 401);
        }
        redirect(url('login.php'));
    }
}

function attemptLogin(string $username, string $password): bool
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT id, username, password_hash, display_name FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['display_name'] = $user['display_name'];

    return true;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
}
