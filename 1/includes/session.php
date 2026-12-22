<?php
if ($page == 'logout' && $request->isPost()) {
    $userController->logout();
}

$user = null;
if (isset($_SESSION['uid'])) {
    $user = $userModel->find($_SESSION['uid']);
}
if (!$user && $page != 'login' && $page != 'register') {
    header('Location: ?page=login');
    exit;
}
