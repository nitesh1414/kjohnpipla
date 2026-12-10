<?php
require_once __DIR__ . '/include/config.php';
$staff = db_all("SELECT * FROM staff_list ORDER BY id ASC");
$total = count($staff);
$trained = 0;
foreach ($staff as $s) {
    if (stripos((string) $s['trained_untrained'], 'trained') !== false && stripos((string) $s['trained_untrained'], 'un') === false) {
        $trained++;
    }
}

$page_title = 'Staff List';
$page_desc = 'Our teaching faculty at K John Public School, Pipla Nagpur — qualifications and training.';
include __DIR__ . '/header.php';
page_hero('Our Faculty', 'Qualified teachers who know their students by name.', 'assets/img/page-hero/learning.webp', array(array('label' => 'Staff List')));
?>
<section class="section">
  <div class="container">
    <div class="grid-3 mb-4">
      <div class="card card--pad" data-reveal>
        <span class="feature__icon"><?php echo icon('users'); ?></span>
        <strong style="font-family:var(--font-display);font-size:1.9rem;display:block;line-height:1"><?php echo $total; ?></strong>
        <span class="muted" style="font-size:.84rem">Faculty members listed</span>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="feature__icon"><?php echo icon('award'); ?></span>
        <strong style="font-family:var(--font-display);font-size:1.9rem;display:block;line-height:1"><?php echo $trained; ?></strong>
        <span class="muted" style="font-size:.84rem">B.Ed / trained teachers</span>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="feature__icon"><?php echo icon('graduation'); ?></span>
        <strong style="font-family:var(--font-display);font-size:1.9rem;display:block;line-height:1">1:<?php echo $total ? max(1, (int) round(1600 / max(1, $total))) : '—'; ?></strong>
        <span class="muted" style="font-size:.84rem">Approx. teacher–student ratio</span>
      </div>
    </div>

    <div class="cluster" style="justify-content:space-between;margin-bottom:1rem" data-reveal>
      <div class="section-heading" style="margin:0">
        <span class="eyebrow">Directory</span>
        <h2 style="font-size:1.7rem">Teaching staff</h2>
      </div>
      <label class="field" style="margin:0;min-width:260px">
        <span class="sr-only">Search staff</span>
        <span class="search-field">
          <?php echo icon('search'); ?>
          <input type="search" data-table-filter="staffTable" placeholder="Search by name or qualification" aria-label="Search staff">
        </span>
      </label>
    </div>

    <?php if ($staff): ?>
      <div class="table-wrap" data-reveal>
        <table class="table" id="staffTable">
          <thead><tr><th style="width:60px">#</th><th>Name of teacher</th><th>Educational qualification</th><th>Trained / untrained</th></tr></thead>
          <tbody>
            <?php foreach ($staff as $i => $row): ?>
              <tr data-search="<?php echo e(strtolower($row['teacher_name'] . ' ' . $row['qualification'] . ' ' . $row['trained_untrained'])); ?>">
                <td class="muted"><?php echo $i + 1; ?></td>
                <td><strong><?php echo e($row['teacher_name']); ?></strong></td>
                <td><?php echo e($row['qualification']); ?></td>
                <td>
                  <?php if (stripos((string) $row['trained_untrained'], 'trained') !== false): ?>
                    <span class="badge badge--green"><?php echo e($row['trained_untrained']); ?></span>
                  <?php else: ?>
                    <span class="badge badge--soft"><?php echo e($row['trained_untrained'] ?: '—'); ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="form-note mt-2" data-filter-empty hidden>No staff member matches that search.</p>
    <?php else: ?>
      <?php empty_state('Staff directory is being updated'); ?>
    <?php endif; ?>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
