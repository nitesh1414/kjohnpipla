<?php
require_once __DIR__ . '/include/config.php';
$rows = db_all("SELECT * FROM mandatory_disclosure ORDER BY id ASC");

$page_title = 'Mandatory Disclosures';
$page_desc = 'CBSE mandatory public disclosures and school certificates for K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('Mandatory Disclosures', 'Certificates and public disclosures, available for download.', 'assets/img/page-hero/children.webp', array(array('label' => 'Mandatory Disclosures')));
?>
<section class="section">
  <div class="container">
    <div class="alert alert--info" data-reveal><?php echo icon('shield'); ?><span>All documents below are published in line with CBSE mandatory public disclosure requirements. Open a document to view or download it.</span></div>
    <div data-reveal style="margin-top:1.25rem">
      <?php document_list($rows, 'mandatory_disclosure_gallery'); ?>
    </div>
  </div>
</section>
<?php cta_band('Need a certified copy?', 'The school office can provide attested copies of any disclosure document during working hours.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
