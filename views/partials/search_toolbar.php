<?php
declare(strict_types=1);

$fields = allowed_search_fields();
?>
<form class="search-toolbar" method="GET" action="index.php" role="search" aria-label="Filter student records">
    <div class="search-input-wrap">
        <svg class="icon search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <label class="sr-only" for="searchInput">Search students</label>
        <input
            type="search"
            id="searchInput"
            name="search"
            class="input search-input"
            value="<?= e($search) ?>"
            placeholder="Search records"
            autocomplete="off"
        >
        <kbd class="keycap search-keycap" aria-hidden="true">/</kbd>
    </div>

    <div class="toolbar-controls">
        <label class="sr-only" for="searchField">Search field</label>
        <select id="searchField" name="field" class="select toolbar-select">
            <?php foreach ($fields as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $searchField === $key ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($sortBy !== 'roll'): ?>
            <input type="hidden" name="sort" value="<?= e($sortBy) ?>">
        <?php endif; ?>
        <?php if ($sortDir !== 'asc'): ?>
            <input type="hidden" name="dir" value="<?= e($sortDir) ?>">
        <?php endif; ?>

        <button type="submit" class="btn btn--secondary">Filter</button>

        <?php if ($search !== ''): ?>
            <a class="btn btn--ghost" href="<?= e(build_query_url(['sort' => $sortBy !== 'roll' ? $sortBy : '', 'dir' => $sortDir !== 'asc' ? $sortDir : ''])) ?>">
                Clear
            </a>
        <?php endif; ?>
    </div>
</form>
