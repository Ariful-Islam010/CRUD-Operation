<?php
declare(strict_types=1);

$totalCount  = max(0, (int) $stats['total']);
$maleCount   = (int) ($stats['genders']['Male'] ?? 0);
$femaleCount = (int) ($stats['genders']['Female'] ?? 0);
$otherCount  = (int) ($stats['genders']['Other'] ?? 0);

$malePct   = $totalCount > 0 ? round(($maleCount / $totalCount) * 100, 1) : 0;
$femalePct = $totalCount > 0 ? round(($femaleCount / $totalCount) * 100, 1) : 0;
$otherPct  = $totalCount > 0 ? max(0, round(100 - $malePct - $femalePct, 1)) : 0;
?>
<section class="stats-strip" aria-label="Roster summary">
    <div class="stat-card">
        <span class="stat-label">Enrolled students</span>
        <span class="stat-value mono"><?= e((string) $totalCount) ?></span>
        <span class="stat-meta"><?= e((string) count($students)) ?> shown in table</span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Average age</span>
        <span class="stat-value mono"><?= $totalCount > 0 ? e(number_format((float) $stats['avg_age'], 1)) : '—' ?></span>
        <span class="stat-meta">Years across roster</span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Cities</span>
        <span class="stat-value mono"><?= e((string) $stats['city_count']) ?></span>
        <span class="stat-meta">Distinct locations</span>
    </div>

    <div class="stat-card stat-card--wide">
        <div class="distribution-head">
            <span class="stat-label">Gender distribution</span>
            <span class="stat-meta mono">
                <?= e((string) $maleCount) ?>M · <?= e((string) $femaleCount) ?>F<?= $otherCount > 0 ? ' · ' . e((string) $otherCount) . 'O' : '' ?>
            </span>
        </div>

        <div class="distribution-bar" role="img" aria-label="Gender ratio: <?= e((string) $maleCount) ?> Male, <?= e((string) $femaleCount) ?> Female, <?= e((string) $otherCount) ?> Other">
            <?php if ($malePct > 0): ?>
                <span class="dist-seg dist-seg--male" style="width: <?= e((string) $malePct) ?>%"></span>
            <?php endif; ?>
            <?php if ($femalePct > 0): ?>
                <span class="dist-seg dist-seg--female" style="width: <?= e((string) $femalePct) ?>%"></span>
            <?php endif; ?>
            <?php if ($otherPct > 0): ?>
                <span class="dist-seg dist-seg--other" style="width: <?= e((string) $otherPct) ?>%"></span>
            <?php endif; ?>
        </div>

        <div class="distribution-legend">
            <span class="legend-item">
                <span class="legend-swatch legend-swatch--male" aria-hidden="true"></span>
                <span>Male <span class="mono"><?= e((string) $malePct) ?>%</span></span>
            </span>
            <span class="legend-item">
                <span class="legend-swatch legend-swatch--female" aria-hidden="true"></span>
                <span>Female <span class="mono"><?= e((string) $femalePct) ?>%</span></span>
            </span>
            <?php if ($otherCount > 0): ?>
                <span class="legend-item">
                    <span class="legend-swatch legend-swatch--other" aria-hidden="true"></span>
                    <span>Other <span class="mono"><?= e((string) $otherPct) ?>%</span></span>
                </span>
            <?php endif; ?>
        </div>
    </div>
</section>
