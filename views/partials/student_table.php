<?php
declare(strict_types=1);

$sortColumns = [
    'roll'   => 'Roll',
    'name'   => 'Name',
    'gender' => 'Gender',
    'age'    => 'Age',
    'city'   => 'City',
];

$makeSortUrl = static function (string $col) use ($search, $searchField, $sortBy, $sortDir): string {
    $nextDir = ($sortBy === $col && $sortDir === 'asc') ? 'desc' : 'asc';
    return build_query_url([
        'search' => $search,
        'field'  => $search !== '' ? $searchField : '',
        'sort'   => $col,
        'dir'    => $nextDir,
    ]);
};
?>
<div class="table-card">
    <div class="table-card-header">
        <h2 class="section-heading">Students</h2>
        <span class="result-count mono">
            <?php if ($search !== ''): ?>
                <?= e((string) count($students)) ?> match<?= count($students) === 1 ? '' : 'es' ?> for "<?= e($search) ?>"
            <?php else: ?>
                <?= e((string) count($students)) ?> total
            <?php endif; ?>
        </span>
    </div>

    <?php if (empty($students)): ?>
        <div class="empty-state">
            <svg class="icon empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <line x1="17" y1="8" x2="22" y2="13"/>
                <line x1="22" y1="8" x2="17" y2="13"/>
            </svg>
            <p class="empty-title">
                <?= $search !== '' ? 'No matching student records' : 'No students in the registry' ?>
            </p>
            <p class="empty-desc">
                <?= $search !== '' ? 'Try a different keyword or switch the search field to all fields.' : 'Use the record panel to add the first student entry.' ?>
            </p>
            <?php if ($search !== ''): ?>
                <a class="btn btn--secondary btn--sm" href="index.php">Reset filter</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach ($sortColumns as $colKey => $colLabel): ?>
                            <?php
                            $isSorted  = ($sortBy === $colKey);
                            $ariaSort  = $isSorted ? ($sortDir === 'asc' ? 'ascending' : 'descending') : 'none';
                            $isNumeric = ($colKey === 'age');
                            ?>
                            <th scope="col" aria-sort="<?= e($ariaSort) ?>" class="<?= $isNumeric ? 'col-num' : '' ?>">
                                <a class="sort-link <?= $isSorted ? 'is-sorted' : '' ?>" href="<?= e($makeSortUrl($colKey)) ?>">
                                    <span><?= e($colLabel) ?></span>
                                    <svg class="icon sort-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <?php if ($isSorted && $sortDir === 'desc'): ?>
                                            <path d="m6 9 6 6 6-6"/>
                                        <?php elseif ($isSorted): ?>
                                            <path d="m18 15-6-6-6 6"/>
                                        <?php else: ?>
                                            <path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/>
                                        <?php endif; ?>
                                    </svg>
                                </a>
                            </th>
                        <?php endforeach; ?>
                        <th scope="col" class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $row): ?>
                        <?php
                        $rowRoll   = (int) $row['roll'];
                        $isRowEdit = ($activeEditRoll === $rowRoll);
                        $editUrl   = build_query_url(array_merge($queryContext, ['edit' => $rowRoll])) . '#student-form-panel';
                        ?>
                        <tr class="<?= $isRowEdit ? 'is-selected' : '' ?>">
                            <td class="col-roll">
                                <span class="roll-badge mono">#<?= e((string) $rowRoll) ?></span>
                            </td>
                            <td class="col-name">
                                <span class="student-name"><?= e($row['name']) ?></span>
                            </td>
                            <td class="col-gender">
                                <span class="gender-label">
                                    <span class="gender-dot gender-dot--<?= e(strtolower((string) $row['gender'])) ?>" aria-hidden="true"></span>
                                    <?= e($row['gender']) ?>
                                </span>
                            </td>
                            <td class="col-num mono"><?= e((string) $row['age']) ?></td>
                            <td class="col-city"><?= e($row['city']) ?></td>
                            <td class="col-actions">
                                <div class="row-actions">
                                    <a
                                        class="icon-btn"
                                        href="<?= e($editUrl) ?>"
                                        aria-label="Edit <?= e($row['name']) ?>"
                                        title="Edit record"
                                    >
                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                        </svg>
                                    </a>
                                    <button
                                        type="button"
                                        class="icon-btn icon-btn--danger js-delete-btn"
                                        data-roll="<?= e((string) $rowRoll) ?>"
                                        data-name="<?= e($row['name']) ?>"
                                        aria-label="Remove <?= e($row['name']) ?>"
                                        title="Remove record"
                                    >
                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
