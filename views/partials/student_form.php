<?php
declare(strict_types=1);
?>
<div class="form-card" id="student-form-panel">
    <div class="form-card-header">
        <div>
            <h2 class="section-heading">
                <?= $isEditing ? 'Edit student' : 'Add student' ?>
            </h2>
            <p class="form-subtitle">
                <?= $isEditing ? 'Updating roll #' . e((string) $formData['roll']) : 'Next available roll is #' . e((string) $nextRoll) ?>
            </p>
        </div>
        <?php if ($isEditing): ?>
            <a class="btn btn--ghost btn--sm" href="<?= e(build_query_url($queryContext)) ?>">Cancel</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($formErrors)): ?>
        <div class="error-summary" role="alert" tabindex="-1" id="formErrorSummary" aria-labelledby="errorSummaryTitle">
            <h3 class="error-summary-title" id="errorSummaryTitle">Check the highlighted fields</h3>
            <ul class="error-summary-list">
                <?php foreach ($formErrors as $fieldKey => $errMsg): ?>
                    <li>
                        <?php if ($fieldKey !== 'general'): ?>
                            <a href="#field-<?= e($fieldKey) ?>"><?= e($errMsg) ?></a>
                        <?php else: ?>
                            <span><?= e($errMsg) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e(build_query_url($queryContext)) ?>" class="student-form" id="studentForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">

        <div class="form-field <?= isset($formErrors['roll']) ? 'has-error' : '' ?>">
            <label class="field-label" for="field-roll">Roll number</label>
            <input
                type="number"
                id="field-roll"
                name="roll"
                class="input mono"
                value="<?= e($formData['roll']) ?>"
                placeholder="<?= e((string) $nextRoll) ?>"
                min="1"
                max="999999"
                <?= $isEditing ? 'readonly' : 'required' ?>
                aria-invalid="<?= isset($formErrors['roll']) ? 'true' : 'false' ?>"
                <?= isset($formErrors['roll']) ? 'aria-describedby="err-roll"' : '' ?>
            >
            <?php if (isset($formErrors['roll'])): ?>
                <p class="field-error" id="err-roll"><?= e($formErrors['roll']) ?></p>
            <?php elseif ($isEditing): ?>
                <p class="field-hint">Roll numbers are fixed primary keys</p>
            <?php endif; ?>
        </div>

        <div class="form-field <?= isset($formErrors['name']) ? 'has-error' : '' ?>">
            <label class="field-label" for="field-name">Full name</label>
            <input
                type="text"
                id="field-name"
                name="name"
                class="input"
                value="<?= e($formData['name']) ?>"
                placeholder="Amina Rahman"
                maxlength="100"
                required
                aria-invalid="<?= isset($formErrors['name']) ? 'true' : 'false' ?>"
                <?= isset($formErrors['name']) ? 'aria-describedby="err-name"' : '' ?>
            >
            <?php if (isset($formErrors['name'])): ?>
                <p class="field-error" id="err-name"><?= e($formErrors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-row-two">
            <div class="form-field <?= isset($formErrors['gender']) ? 'has-error' : '' ?>">
                <label class="field-label" for="field-gender">Gender</label>
                <select
                    id="field-gender"
                    name="gender"
                    class="select"
                    aria-invalid="<?= isset($formErrors['gender']) ? 'true' : 'false' ?>"
                >
                    <?php foreach (allowed_genders() as $g): ?>
                        <option value="<?= e($g) ?>" <?= ($formData['gender'] ?? 'Male') === $g ? 'selected' : '' ?>>
                            <?= e($g) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($formErrors['gender'])): ?>
                    <p class="field-error" id="err-gender"><?= e($formErrors['gender']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field <?= isset($formErrors['age']) ? 'has-error' : '' ?>">
                <label class="field-label" for="field-age">Age</label>
                <input
                    type="number"
                    id="field-age"
                    name="age"
                    class="input mono"
                    value="<?= e($formData['age']) ?>"
                    placeholder="20"
                    min="5"
                    max="100"
                    required
                    aria-invalid="<?= isset($formErrors['age']) ? 'true' : 'false' ?>"
                    <?= isset($formErrors['age']) ? 'aria-describedby="err-age"' : '' ?>
                >
                <?php if (isset($formErrors['age'])): ?>
                    <p class="field-error" id="err-age"><?= e($formErrors['age']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-field <?= isset($formErrors['city']) ? 'has-error' : '' ?>">
            <label class="field-label" for="field-city">City</label>
            <input
                type="text"
                id="field-city"
                name="city"
                class="input"
                value="<?= e($formData['city']) ?>"
                placeholder="Dhaka"
                maxlength="80"
                required
                aria-invalid="<?= isset($formErrors['city']) ? 'true' : 'false' ?>"
                <?= isset($formErrors['city']) ? 'aria-describedby="err-city"' : '' ?>
            >
            <?php if (isset($formErrors['city'])): ?>
                <p class="field-error" id="err-city"><?= e($formErrors['city']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn--full">
                <?= $isEditing ? 'Save changes' : 'Add student' ?>
            </button>
            <?php if ($isEditing): ?>
                <a class="btn btn--secondary btn--full" href="<?= e(build_query_url($queryContext)) ?>">
                    Discard changes
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>
