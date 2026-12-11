<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$modules = admin_modules();
$groups = array(
    'disclosures' => array('Purpose' => 'CBSE mandatory disclosure certificates shown on the Mandatory Disclosures page.', 'page' => 'mandatory-disclosures.php'),
    'fees_docs' => array('Purpose' => 'Class-wise fee statements shown on the Fee Structure page.', 'page' => 'fees-structure.php'),
    'tc_docs' => array('Purpose' => 'Scanned TC registers published on the TC & Leave Record page.', 'page' => 'tc-leave-record.php'),
);

admin_layout_start('Documents', 'documents.php', array('crumb' => 'School website'));
?>
<div class="cms-page-head">
  <div>
    <h2>Documents</h2>
    <p>Certificates and PDFs published for parents and CBSE compliance. Upload a new file to replace an older one.</p>
  </div>
</div>

<div class="cms-grid cms-grid--3">
  <?php foreach ($groups as $key => $meta): ?>
    <?php $module = $modules[$key]; ?>
    <?php
    $total = (int) db_value("SELECT COUNT(*) FROM `" . $module['table'] . "`");
    $withFile = (int) db_value("SELECT COUNT(*) FROM `" . $module['table'] . "` WHERE file_name <> ''");
    ?>
    <section class="cms-card cms-card--pad" style="display:flex;flex-direction:column;gap:.6rem;">
      <span class="cms-stat__icon" style="margin:0;"><?php echo icon($module['icon']); ?></span>
      <h3 class="u-mt-0 u-mb-0"><?php echo e($module['label']); ?></h3>
      <p class="u-small u-muted u-mb-0"><?php echo e($meta['Purpose']); ?></p>
      <p class="u-small"><strong><?php echo $withFile; ?></strong> of <?php echo $total; ?> records have a file attached.</p>
      <div class="u-flex" style="margin-top:auto;">
        <a class="cms-btn cms-btn--sm" href="content.php?module=<?php echo e($key); ?>">Manage</a>
        <a class="cms-btn cms-btn--sm cms-btn--ghost" href="../<?php echo e($meta['page']); ?>" target="_blank" rel="noopener"><?php echo icon('external'); ?>View page</a>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<section class="cms-card cms-card--pad u-mt-2">
  <h3 class="u-mt-0">Publishing a document</h3>
  <ol class="u-small u-muted" style="padding-left:1.2rem;margin:0;">
    <li>Open the list for the section you need and choose <strong>Add document</strong> (or edit an existing row).</li>
    <li>Give it the exact title parents will look for, then attach the PDF — up to 12 MB.</li>
    <li>Save. The document appears on the public page immediately with its download link.</li>
  </ol>
</section>
<?php admin_layout_end(); ?>
