<?php
require_once __DIR__ . '/bootstrap.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: test.php');
    exit;
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);

$tests = array_filter(load_tests(), function ($test) use ($id) {
    return (int) $test['id'] !== $id;
});

save_tests($tests);

header('Location: test.php?deleted=1');
exit;
