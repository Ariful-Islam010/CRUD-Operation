<?php
declare(strict_types=1);
?>
    <dialog class="confirm-dialog" id="deleteDialog" aria-labelledby="deleteDialogTitle" aria-describedby="deleteDialogDesc">
        <div class="dialog-body">
            <div class="dialog-header">
                <h2 class="dialog-title" id="deleteDialogTitle">Remove student record</h2>
            </div>
            <p class="dialog-desc" id="deleteDialogDesc">
                This permanently removes <strong id="deleteStudentName"></strong> (<span class="mono" id="deleteStudentRoll"></span>) from the registry.
            </p>
            <form method="POST" action="<?= e(build_query_url($queryContext)) ?>" class="dialog-actions">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="roll" id="deleteRollInput" value="">
                <button type="button" class="btn btn--secondary" id="cancelDeleteBtn">Cancel</button>
                <button type="submit" class="btn btn--danger">Remove record</button>
            </form>
        </div>
    </dialog>

    <footer class="app-footer">
        <div class="app-footer-inner">
            <span>Student Registry</span>
            <span class="mono"><?= e((string) $stats['total']) ?> records stored</span>
        </div>
    </footer>

    <script src="assets/js/app.js" defer></script>
</body>
</html>
