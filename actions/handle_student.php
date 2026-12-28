<?php
declare(strict_types=1);

/**
 * Validates student form input and returns field-keyed error messages.
 */
function validate_student_input(array $input, bool $isUpdate, PDO $pdo): array
{
    $errors = [];

    $rollRaw = trim((string) ($input['roll'] ?? ''));
    if ($rollRaw === '' || !ctype_digit($rollRaw) || (int) $rollRaw < 1 || (int) $rollRaw > 999999) {
        $errors['roll'] = 'Enter a roll number between 1 and 999999';
    } elseif (!$isUpdate && find_student_by_roll($pdo, (int) $rollRaw) !== null) {
        $errors['roll'] = "Roll #{$rollRaw} is already assigned to another student";
    }

    $name = trim((string) ($input['name'] ?? ''));
    if ($name === '') {
        $errors['name'] = 'Enter the student full name';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors['name'] = 'Name must be between 2 and 100 characters';
    }

    $gender = trim((string) ($input['gender'] ?? ''));
    if (!in_array($gender, allowed_genders(), true)) {
        $errors['gender'] = 'Select a valid gender option';
    }

    $ageRaw = trim((string) ($input['age'] ?? ''));
    if ($ageRaw === '' || !ctype_digit($ageRaw) || (int) $ageRaw < 5 || (int) $ageRaw > 100) {
        $errors['age'] = 'Enter an age between 5 and 100';
    }

    $city = trim((string) ($input['city'] ?? ''));
    if ($city === '') {
        $errors['city'] = 'Enter a city name';
    } elseif (mb_strlen($city) > 80) {
        $errors['city'] = 'City name must be 80 characters or fewer';
    }

    return $errors;
}

/**
 * Handles POST CRUD actions. Returns validation state if submission failed so
 * entered values are preserved without losing user input.
 */
function handle_student_post(PDO $pdo, array $queryContext): array
{
    $state = [
        'errors'     => [],
        'form_data'  => null,
        'is_editing' => false,
    ];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return $state;
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Session expired. Reload the page and try again');
        header('Location: ' . build_query_url($queryContext), true, 303);
        exit;
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete') {
        $roll = filter_var($_POST['roll'] ?? null, FILTER_VALIDATE_INT);
        if ($roll !== false && delete_student($pdo, (int) $roll)) {
            set_flash('success', "Removed student #{$roll}");
        } else {
            set_flash('error', 'Could not find that student record');
        }
        header('Location: ' . build_query_url($queryContext), true, 303);
        exit;
    }

    if ($action === 'create' || $action === 'update') {
        $isUpdate = ($action === 'update');
        $payload = [
            'roll'   => trim((string) ($_POST['roll'] ?? '')),
            'name'   => trim((string) ($_POST['name'] ?? '')),
            'gender' => trim((string) ($_POST['gender'] ?? 'Male')),
            'age'    => trim((string) ($_POST['age'] ?? '')),
            'city'   => trim((string) ($_POST['city'] ?? '')),
        ];

        $errors = validate_student_input($payload, $isUpdate, $pdo);
        if (!empty($errors)) {
            return [
                'errors'     => $errors,
                'form_data'  => $payload,
                'is_editing' => $isUpdate,
            ];
        }

        try {
            if ($isUpdate) {
                $roll = (int) $payload['roll'];
                update_student($pdo, $roll, $payload);
                set_flash('success', "Updated {$payload['name']} (#{$roll})");
            } else {
                create_student($pdo, $payload);
                set_flash('success', "Added {$payload['name']} (#{$payload['roll']})");
            }
        } catch (PDOException $e) {
            return [
                'errors'     => ['general' => 'Database error while saving student record'],
                'form_data'  => $payload,
                'is_editing' => $isUpdate,
            ];
        }

        header('Location: ' . build_query_url($queryContext), true, 303);
        exit;
    }

    return $state;
}
