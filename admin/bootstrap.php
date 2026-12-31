<?php

/**
 * Shared admin helpers: session, authentication, CSRF protection and
 * reading/writing the JSON question store.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

const TESTS_FILE = __DIR__ . '/../data/tests.json';

function is_logged_in(): bool
{
    return ($_SESSION['logged_in'] ?? false) === true;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!hash_equals(csrf_token(), (string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(419);
        exit('Sessiya muddati tugadi, sahifani yangilang.');
    }
}

function load_tests(): array
{
    $data = json_decode((string) @file_get_contents(TESTS_FILE), true);

    return is_array($data) ? $data : [];
}

function save_tests(array $tests): void
{
    file_put_contents(
        TESTS_FILE,
        json_encode(array_values($tests), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}

/**
 * Validates the submitted question form.
 *
 * Returns the normalized question data (without an id) and fills $errors
 * with user-facing messages when the input is invalid.
 */
function validate_test_input(array $input, array &$errors): array
{
    $errors = [];

    $question = trim((string) ($input['question'] ?? ''));
    $rawVariants = is_array($input['variants'] ?? null) ? $input['variants'] : [];
    $selectedIndex = filter_var($input['correctIndex'] ?? null, FILTER_VALIDATE_INT);
    $points = filter_var($input['points'] ?? null, FILTER_VALIDATE_INT);

    // Drop empty options while keeping track of where the correct one moved.
    $variants = [];
    $correctIndex = null;
    foreach (array_values($rawVariants) as $index => $variant) {
        $variant = trim((string) $variant);
        if ($variant === '') {
            continue;
        }
        if ($index === $selectedIndex) {
            $correctIndex = count($variants);
        }
        $variants[] = $variant;
    }

    if ($question === '') {
        $errors[] = 'Savol matnini kiriting.';
    }

    if (count($variants) < 2) {
        $errors[] = 'Kamida 2 ta variant kiriting.';
    }

    if ($correctIndex === null) {
        $errors[] = 'Töğri javob böş bölmagan variantlardan biri bölişi kerak.';
    }

    if ($points === false || $points < 1) {
        $errors[] = 'Ball kamida 1 bölişi kerak.';
    }

    return [
        'question' => $question,
        'variants' => $variants,
        'correctIndex' => $correctIndex ?? 0,
        'points' => $points === false ? 0 : $points,
    ];
}
