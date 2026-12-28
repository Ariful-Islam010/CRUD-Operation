<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/student_repository.php';
require_once __DIR__ . '/actions/handle_student.php';

ensure_session();

$dbError = null;
$pdo     = null;
try {
    $pdo = get_db();
} catch (Throwable $e) {
    $dbError = 'Database connection could not be established. Check configuration settings.';
}

$search      = trim((string) ($_GET['search'] ?? ''));
$searchField = (string) ($_GET['field'] ?? 'all');
if (!array_key_exists($searchField, allowed_search_fields())) {
    $searchField = 'all';
}

$sortBy  = (string) ($_GET['sort'] ?? 'roll');
$sortDir = strtolower((string) ($_GET['dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';

$queryContext = [
    'search' => $search,
    'field'  => $search !== '' ? $searchField : '',
    'sort'   => $sortBy !== 'roll' ? $sortBy : '',
    'dir'    => $sortDir !== 'asc' ? $sortDir : '',
];

$postState = [
    'errors'     => [],
    'form_data'  => null,
    'is_editing' => false,
];

if ($pdo instanceof PDO) {
    $postState = handle_student_post($pdo, $queryContext);
}

$flash       = get_flash();
$students    = [];
$stats       = ['total' => 0, 'avg_age' => 0.0, 'city_count' => 0, 'genders' => ['Male' => 0, 'Female' => 0, 'Other' => 0], 'top_cities' => []];
$editStudent = null;
$nextRoll    = 101;
$dbEngine    = 'Offline';

if ($pdo instanceof PDO) {
    $dbEngine = get_db_engine_label($pdo);
    $students = find_students($pdo, $search, $searchField, $sortBy, $sortDir);
    $stats    = get_roster_stats($pdo);
    $nextRoll = get_next_suggested_roll($pdo);

    if ($postState['form_data'] !== null) {
        $editStudent = $postState['form_data'];
    } elseif (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {
        $found = find_student_by_roll($pdo, (int) $_GET['edit']);
        if ($found !== null) {
            $editStudent = $found;
            $postState['is_editing'] = true;
        }
    }
}

$isEditing  = (bool) $postState['is_editing'];
$formErrors = $postState['errors'];
$formData   = $editStudent ?? [
    'roll'   => '',
    'name'   => '',
    'gender' => 'Male',
    'age'    => '',
    'city'   => '',
];
$activeEditRoll = $isEditing && isset($formData['roll']) ? (int) $formData['roll'] : null;
$csrfToken      = csrf_token();

require __DIR__ . '/views/layout/header.php';
?>
<main class="app-main" id="main-content">
    <?php if ($dbError !== null): ?>
        <div class="alert alert--error" role="alert">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span><?= e($dbError) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flash !== null): ?>
        <div class="alert alert--<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="status" aria-live="polite">
            <?php if ($flash['type'] === 'error'): ?>
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            <?php else: ?>
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            <?php endif; ?>
            <span><?= e($flash['message']) ?></span>
        </div>
    <?php endif; ?>

    <section class="page-head">
        <div>
            <h1 class="page-title">Student registry</h1>
            <p class="page-subtitle">Academic records indexed by roll number</p>
        </div>
        <div class="page-head-meta">
            <span class="engine-status" title="Active storage engine">
                <span class="status-dot" aria-hidden="true"></span>
                <span><?= e($dbEngine) ?> connected</span>
            </span>
        </div>
    </section>

    <?php require __DIR__ . '/views/partials/stats_strip.php'; ?>

    <div class="workspace-grid">
        <section class="roster-column" aria-label="Student roster">
            <?php require __DIR__ . '/views/partials/search_toolbar.php'; ?>
            <?php require __DIR__ . '/views/partials/student_table.php'; ?>
        </section>

        <aside class="detail-column" aria-label="Student record editor">
            <?php require __DIR__ . '/views/partials/student_form.php'; ?>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/views/layout/footer.php'; ?>
