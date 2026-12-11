<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$statuses = array(
    'open' => 'New',
    'contacted' => 'Contacted',
    'admitted' => 'Admitted',
    'closed' => 'Closed',
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        flash('error', 'Your session expired. Please try again.');
        redirect('applications.php');
    }
    $id = (int) post('id');
    $status = post('status');
    if ($id && isset($statuses[$status])) {
        db_query("UPDATE tbl_onlinereg SET status = ?, remark = ? WHERE regid = ?", array($status, post('remark'), $id));
        activity_log('updated', 'application', $id, 'Status → ' . $statuses[$status]);
        flash('success', 'Enquiry marked as ' . strtolower($statuses[$status]) . '.');
    }
    redirect('applications.php' . ($id ? '?id=' . $id : ''));
}

$id = (int) get_param('id', '0');
if ($id) {
    $application = db_row("SELECT * FROM tbl_onlinereg WHERE regid = ?", array($id));
    if (!$application) {
        flash('error', 'That enquiry could not be found.');
        redirect('applications.php');
    }
    $fields = array(
        'Student name' => 'studentname',
        'Date of birth' => 'dob',
        'Gender' => 'gender',
        'Class applied for' => 'class',
        'Institute' => 'intname',
        'Mode of enquiry' => 'moe',
        'Father' => 'fathername',
        'Father qualification' => 'fatherq',
        'Father occupation' => 'fathero',
        'Mother' => 'mothername',
        'Mother qualification' => 'motherq',
        'Mother occupation' => 'mothero',
        'Previous school' => 'psname',
        'Previous school address' => 'psaddr',
        'Reason for seeking admission' => 'reason',
        'Contact number' => 'ctnno',
        'Alternate number' => 'wctno',
        'Email' => 'emailid',
        'Address' => 'addr1',
        'Address (line 2)' => 'addr2',
        'Bus stop' => 'bstop',
        'Questions' => 'quries',
        'Registration year' => 'regyear',
        'Received on' => 'dor',
    );
    $status = $application['status'] ?: 'open';
    admin_layout_start($application['studentname'] ?: 'Enquiry', 'applications.php', array('crumb' => 'Admission enquiries'));
    ?>
    <div class="cms-page-head">
      <div>
        <h2><?php echo e($application['studentname'] ?: 'Enquiry #' . $id); ?></h2>
        <p>Class <?php echo e($application['class']); ?> · <?php echo e($application['intname']); ?> · received <?php echo e($application['dor'] ? date('d M Y, H:i', strtotime($application['dor'])) : '—'); ?></p>
      </div>
      <div class="cms-actions">
        <a class="cms-btn cms-btn--ghost" href="applications.php"><?php echo icon('chevron-left'); ?>All enquiries</a>
        <button class="cms-btn cms-btn--soft" type="button" onclick="window.print()"><?php echo icon('file'); ?>Print</button>
        <?php if (!empty($application['emailid'])): ?>
          <a class="cms-btn cms-btn--accent" href="mailto:<?php echo e($application['emailid']); ?>?subject=<?php echo e(rawurlencode('Admission enquiry — ' . $application['studentname'])); ?>"><?php echo icon('message'); ?>Email parent</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="cms-stats" style="grid-template-columns:repeat(3,minmax(0,1fr));">
      <div class="cms-stat">
        <div class="cms-stat__label">Status</div>
        <div class="cms-stat__value" style="font-size:1.1rem;"><?php echo e($statuses[$status] ?? ucfirst($status)); ?></div>
      </div>
      <div class="cms-stat">
        <div class="cms-stat__label">Contact</div>
        <div class="cms-stat__value" style="font-size:1.1rem;"><a href="tel:<?php echo e($application['ctnno']); ?>"><?php echo e($application['ctnno'] ?: '—'); ?></a></div>
      </div>
      <div class="cms-stat">
        <div class="cms-stat__label">Registration year</div>
        <div class="cms-stat__value" style="font-size:1.1rem;"><?php echo e($application['regyear'] ? admission_year_display($application['regyear']) : '—'); ?></div>
      </div>
    </div>

    <div class="cms-grid cms-grid--2">
      <section class="cms-card">
        <header class="cms-card__head"><div><h3>Enquiry details</h3><p>Submitted through the website form</p></div></header>
        <div class="cms-card--pad">
          <div class="record">
            <?php foreach ($fields as $label => $column): ?>
              <?php $value = trim((string) ($application[$column] ?? '')); ?>
              <?php if ($column === 'regyear' && $value !== '') { $value = admission_year_display($value); } ?>
              <div class="record__item">
                <span><?php echo e($label); ?></span>
                <strong><?php echo $value !== '' ? nl2br(e($value)) : '—'; ?></strong>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="cms-card">
        <header class="cms-card__head"><div><h3>Follow-up</h3><p>Update the status and keep notes for the office</p></div></header>
        <div class="cms-card--pad">
          <form method="post" action="applications.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
            <div class="cms-field">
              <label for="status">Status</label>
              <select id="status" name="status">
                <?php foreach ($statuses as $value => $label): ?>
                  <option value="<?php echo e($value); ?>"<?php echo $status === $value ? ' selected' : ''; ?>><?php echo e($label); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="cms-field u-mt-2">
              <label for="remark">Office notes</label>
              <textarea id="remark" name="remark" rows="5" placeholder="Called parent, documents pending…"><?php echo e($application['remark'] ?? ''); ?></textarea>
              <p class="cms-hint">Visible only to staff signed in to the CMS.</p>
            </div>
            <button class="cms-btn u-mt-2" type="submit"><?php echo icon('check'); ?>Save follow-up</button>
          </form>
        </div>
      </section>
    </div>
    <?php admin_layout_end();
    exit;
}

/* ---------- Filters & export ---------- */
$q = get_param('q');
$statusFilter = get_param('status');
$classFilter = get_param('class');
$where = '1=1';
$params = array();
if ($q !== '') {
    $where .= " AND (studentname LIKE ? OR fathername LIKE ? OR mothername LIKE ? OR ctnno LIKE ? OR emailid LIKE ?)";
    $like = '%' . $q . '%';
    $params = array_merge($params, array($like, $like, $like, $like, $like));
}
if ($statusFilter === 'open') {
    $where .= " AND (status = 'open' OR status IS NULL OR status = '')";
} elseif (isset($statuses[$statusFilter])) {
    $where .= " AND status = ?";
    $params[] = $statusFilter;
}
if ($classFilter !== '') {
    $where .= " AND class = ?";
    $params[] = $classFilter;
}

if (get_param('export') === 'csv') {
    $rows = db_all("SELECT * FROM tbl_onlinereg WHERE $where ORDER BY regid DESC", $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="kjps-admission-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    if ($rows) {
        fputcsv($out, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($out, array_values($row));
        }
    }
    fclose($out);
    exit;
}

$page = max(1, (int) get_param('page', '1'));
$perPage = 20;
$total = (int) db_value("SELECT COUNT(*) FROM tbl_onlinereg WHERE $where", $params);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$applications = db_all("SELECT * FROM tbl_onlinereg WHERE $where ORDER BY regid DESC LIMIT $perPage OFFSET $offset", $params);
$classes = db_all("SELECT DISTINCT class FROM tbl_onlinereg WHERE class <> '' ORDER BY class ASC");

admin_layout_start('Admission enquiries', 'applications.php', array('crumb' => 'Enquiries'));
?>
<div class="cms-page-head">
  <div>
    <h2>Admission enquiries</h2>
    <p><?php echo $total; ?> enquiry<?php echo $total === 1 ? '' : 'ies'; ?> received through the online registration form.</p>
  </div>
  <div class="cms-actions">
    <a class="cms-btn cms-btn--ghost" href="applications.php?<?php echo e(http_build_query(array_filter(array('q' => $q, 'status' => $statusFilter, 'class' => $classFilter, 'export' => 'csv')))); ?>"><?php echo icon('download'); ?>Export CSV</a>
  </div>
</div>

<form class="cms-toolbar" method="get" action="applications.php">
  <div class="cms-search">
    <?php echo icon('search'); ?>
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Name, phone or email…" aria-label="Search enquiries">
  </div>
  <select name="status" aria-label="Status" style="max-width:180px;">
    <option value="">All statuses</option>
    <?php foreach ($statuses as $value => $label): ?>
      <option value="<?php echo e($value); ?>"<?php echo $statusFilter === $value ? ' selected' : ''; ?>><?php echo e($label); ?></option>
    <?php endforeach; ?>
  </select>
  <select name="class" aria-label="Class" style="max-width:150px;">
    <option value="">All classes</option>
    <?php foreach ($classes as $class): ?>
      <option value="<?php echo e($class['class']); ?>"<?php echo $classFilter === $class['class'] ? ' selected' : ''; ?>><?php echo e($class['class']); ?></option>
    <?php endforeach; ?>
  </select>
  <button class="cms-btn cms-btn--ghost" type="submit">Filter</button>
  <?php if ($q !== '' || $statusFilter !== '' || $classFilter !== ''): ?>
    <a class="cms-link" href="applications.php">Reset</a>
  <?php endif; ?>
</form>

<?php if (!$applications): ?>
  <div class="cms-card cms-empty">
    <?php echo icon('clipboard'); ?>
    <h3>No matching enquiries</h3>
    <p><?php echo $total ? 'Try clearing the filters.' : 'Enquiries submitted on the website will appear here automatically.'; ?></p>
  </div>
<?php else: ?>
  <div class="cms-table-wrap">
    <table class="cms-table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Class</th>
          <th>Parent / guardian</th>
          <th>Contact</th>
          <th>Received</th>
          <th>Status</th>
          <th class="u-right">Open</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($applications as $row): ?>
          <?php $rowStatus = $row['status'] ?: 'open'; ?>
          <tr>
            <td>
              <div class="cms-table__title">
                <span class="cms-avatar" style="width:34px;height:34px;font-size:.8rem;border-radius:9px;"><?php echo e(strtoupper(substr($row['studentname'] ?: '?', 0, 1))); ?></span>
                <span>
                  <strong><?php echo e($row['studentname'] ?: 'Unnamed'); ?></strong>
                  <span><?php echo e($row['intname']); ?></span>
                </span>
              </div>
            </td>
            <td><?php echo e($row['class']); ?></td>
            <td class="u-small"><?php echo e($row['fathername'] ?: ($row['mothername'] ?: '—')); ?></td>
            <td class="u-small"><a href="tel:<?php echo e($row['ctnno']); ?>"><?php echo e($row['ctnno']); ?></a></td>
            <td class="u-small u-muted u-nowrap"><?php echo e(admin_time_ago($row['dor'])); ?></td>
            <td><span class="cms-pill <?php echo $rowStatus === 'open' ? 'cms-pill--orange' : ($rowStatus === 'admitted' ? 'cms-pill--green' : 'cms-pill--grey'); ?>"><?php echo e($statuses[$rowStatus] ?? $rowStatus); ?></span></td>
            <td class="u-right"><a class="cms-row-btn" href="applications.php?id=<?php echo (int) $row['regid']; ?>" aria-label="Open enquiry"><?php echo icon('chevron-right'); ?></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php admin_pagination($page, $pages, array('q' => $q ?: null, 'status' => $statusFilter ?: null, 'class' => $classFilter ?: null)); ?>
<?php endif; ?>
<?php admin_layout_end(); ?>
