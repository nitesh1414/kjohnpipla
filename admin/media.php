<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

/** Folder used for new uploads in an album. */
function cms_album_folder(array $album)
{
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $album['albumName']));
    $slug = trim($slug, '-');
    if ($slug === '') {
        $slug = 'album';
    }
    return 'uploads/gallery/' . (int) $album['albumID'] . '-' . $slug;
}

function cms_slug($value)
{
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $value));
    return trim($slug, '-') ?: 'photo';
}

$action = post('action');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        flash('error', 'Your session expired. Please try again.');
        redirect('media.php');
    }

    try {
        if ($action === 'create_album') {
            $name = post('album_name');
            if ($name === '') {
                throw new RuntimeException('Give the album a name.');
            }
            db_query("INSERT INTO tblalbum (albumName) VALUES (?)", array($name));
            activity_log('created', 'album', db_insert_id(), $name);
            flash('success', 'Album “' . $name . '” created. Upload the photographs now.');
            redirect('media.php?album=' . (int) db_insert_id());
        }

        if ($action === 'rename_album') {
            $id = (int) post('album_id');
            $name = post('album_name');
            if ($id <= 0 || $name === '') {
                throw new RuntimeException('Album name cannot be empty.');
            }
            db_query("UPDATE tblalbum SET albumName = ? WHERE albumID = ?", array($name, $id));
            activity_log('renamed', 'album', $id, $name);
            flash('success', 'Album renamed.');
            redirect('media.php?album=' . $id);
        }

        if ($action === 'delete_album') {
            $id = (int) post('album_id');
            $album = db_row("SELECT * FROM tblalbum WHERE albumID = ?", array($id));
            if (!$album) {
                throw new RuntimeException('That album no longer exists.');
            }
            $images = db_all("SELECT * FROM tblimages WHERE albumID = ?", array($id));
            $removed = 0;
            foreach ($images as $image) {
                $path = media_url($image['imgPath']);
                if ($path && strpos($path, '..') === false && is_file(KJPS_ROOT . '/' . $path)) {
                    @unlink(KJPS_ROOT . '/' . $path);
                    $removed++;
                }
            }
            db_query("DELETE FROM tblimages WHERE albumID = ?", array($id));
            db_query("DELETE FROM tblalbum WHERE albumID = ?", array($id));
            activity_log('deleted', 'album', $id, $album['albumName']);
            flash('success', 'Album deleted along with ' . $removed . ' photograph(s).');
            redirect('media.php');
        }

        if ($action === 'upload') {
            $id = (int) post('album_id');
            $album = db_row("SELECT * FROM tblalbum WHERE albumID = ?", array($id));
            if (!$album) {
                throw new RuntimeException('Choose an album first.');
            }
            $dir = cms_album_folder($album);
            $target = KJPS_ROOT . '/' . $dir;
            if (!is_dir($target) && !@mkdir($target, 0775, true) && !is_dir($target)) {
                throw new RuntimeException('Could not create the album folder.');
            }
            $files = $_FILES['files'] ?? null;
            if (!$files || !isset($files['name'])) {
                throw new RuntimeException('Choose at least one photograph.');
            }
            $names = is_array($files['name']) ? $files['name'] : array($files['name']);
            $tmpNames = is_array($files['tmp_name']) ? $files['tmp_name'] : array($files['tmp_name']);
            $sizes = is_array($files['size']) ? $files['size'] : array($files['size']);
            $errors = is_array($files['error']) ? $files['error'] : array($files['error']);
            $allowed = array('jpg', 'jpeg', 'png', 'webp', 'gif');
            $saved = 0;
            $problems = array();
            foreach ($names as $index => $original) {
                if (($errors[$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if (($errors[$index] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                    $problems[] = $original . ' could not be uploaded.';
                    continue;
                }
                if (($sizes[$index] ?? 0) > 10 * 1024 * 1024) {
                    $problems[] = $original . ' is larger than 10 MB.';
                    continue;
                }
                $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed, true) || @getimagesize($tmpNames[$index]) === false) {
                    $problems[] = $original . ' is not a supported image.';
                    continue;
                }
                $filename = cms_slug(pathinfo($original, PATHINFO_FILENAME)) . '-' . date('Ymd-His') . '-' . $index . '.' . $ext;
                if (move_uploaded_file($tmpNames[$index], $target . '/' . $filename)) {
                    db_query("INSERT INTO tblimages (albumID, imgPath, title, `desc`) VALUES (?, ?, ?, '')", array($id, $dir . '/' . $filename, ''));
                    $saved++;
                } else {
                    $problems[] = $original . ' could not be saved.';
                }
            }
            activity_log('uploaded photos', 'album', $id, $saved . ' photo(s)');
            if ($saved) {
                flash('success', $saved . ' photograph(s) added to “' . $album['albumName'] . '”.');
            }
            if ($problems) {
                flash('error', implode(' ', array_slice($problems, 0, 3)));
            }
            redirect('media.php?album=' . $id);
        }

        if ($action === 'delete_image') {
            $imageId = (int) post('image_id');
            $albumId = (int) post('album_id');
            $image = db_row("SELECT * FROM tblimages WHERE imgID = ?", array($imageId));
            if (!$image) {
                throw new RuntimeException('That photograph no longer exists.');
            }
            $path = media_url($image['imgPath']);
            if ($path && strpos($path, '..') === false && is_file(KJPS_ROOT . '/' . $path)) {
                @unlink(KJPS_ROOT . '/' . $path);
            }
            db_query("DELETE FROM tblimages WHERE imgID = ?", array($imageId));
            activity_log('deleted photo', 'album', $albumId, $image['imgPath']);
            flash('success', 'Photograph removed.');
            redirect('media.php?album=' . $albumId);
        }

        if ($action === 'caption') {
            $imageId = (int) post('image_id');
            $title = post('title');
            $albumId = (int) post('album_id');
            db_query("UPDATE tblimages SET title = ? WHERE imgID = ?", array(mb_substr($title, 0, 180), $imageId));
            flash('success', 'Caption updated.');
            redirect('media.php?album=' . $albumId);
        }
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
        $fallback = (int) post('album_id');
        redirect($fallback ? 'media.php?album=' . $fallback : 'media.php');
    }
}

$albums = db_all("SELECT * FROM tblalbum ORDER BY albumID DESC");
$counts = array();
foreach (db_all("SELECT albumID, COUNT(*) AS total, MAX(imgID) AS cover FROM tblimages GROUP BY albumID") as $countRow) {
    $counts[(int) $countRow['albumID']] = $countRow;
}
$totalPhotos = (int) db_value("SELECT COUNT(*) FROM tblimages");

$activeId = (int) get_param('album', '0');
$activeAlbum = null;
if ($activeId) {
    $activeAlbum = db_row("SELECT * FROM tblalbum WHERE albumID = ?", array($activeId));
}
$photos = $activeAlbum ? db_all("SELECT * FROM tblimages WHERE albumID = ? ORDER BY imgID DESC", array($activeId)) : array();

admin_layout_start($activeAlbum ? $activeAlbum['albumName'] : 'Gallery', 'media.php', array('crumb' => 'Website content'));
?>
<div class="cms-page-head">
  <div>
    <h2><?php echo $activeAlbum ? e($activeAlbum['albumName']) : 'Photo gallery'; ?></h2>
    <p>
      <?php if ($activeAlbum): ?>
        <?php echo count($photos); ?> photographs · <a href="media.php">All albums</a>
      <?php else: ?>
        <?php echo count($albums); ?> albums · <?php echo $totalPhotos; ?> photographs. Albums appear on the public gallery page.
      <?php endif; ?>
    </p>
  </div>
  <div class="cms-actions">
    <?php if ($activeAlbum): ?>
      <a class="cms-btn cms-btn--ghost" href="media.php"><?php echo icon('chevron-left'); ?>All albums</a>
      <a class="cms-btn cms-btn--soft" href="../gallery.php?q=<?php echo (int) $activeId; ?>" target="_blank" rel="noopener"><?php echo icon('external'); ?>View album</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!$activeAlbum): ?>
  <div class="cms-grid cms-grid--2">
    <div class="cms-card cms-card--pad">
      <h3 class="u-mt-0">New album</h3>
      <p class="u-small u-muted">Group photographs by event or year, then upload in bulk.</p>
      <form method="post" action="media.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="create_album">
        <div class="cms-field">
          <label for="album_name">Album name</label>
          <input id="album_name" type="text" name="album_name" placeholder="e.g. Independence Day 2026" required>
        </div>
        <button class="cms-btn u-mt-2" type="submit"><?php echo icon('plus'); ?>Create album</button>
      </form>
    </div>
    <div class="cms-card cms-card--pad">
      <h3 class="u-mt-0">Photo tips</h3>
      <ul class="u-small u-muted" style="padding-left:1.1rem;margin:0;">
        <li>Upload landscape photos at 1600px or wider — they look crisp on phones.</li>
        <li>Keep each file under 10 MB; the site resizes them automatically.</li>
        <li>Use the caption field so photographs are readable by screen readers.</li>
        <li>Delete blurry or duplicate shots instead of letting albums grow stale.</li>
      </ul>
    </div>
  </div>

  <h3 class="u-small u-muted" style="text-transform:uppercase;letter-spacing:.12em;margin:1.5rem 0 .75rem;">Albums</h3>
  <?php if ($albums): ?>
    <div class="album-cards">
      <?php foreach ($albums as $album): ?>
        <?php
        $info = $counts[(int) $album['albumID']] ?? null;
        $cover = null;
        if ($info && $info['cover']) {
            $coverRow = db_row("SELECT imgPath FROM tblimages WHERE imgID = ?", array((int) $info['cover']));
            if ($coverRow) {
                $cover = media_url($coverRow['imgPath']);
            }
        }
        ?>
        <article class="album-card">
          <a class="album-card__media" href="media.php?album=<?php echo (int) $album['albumID']; ?>">
            <?php $coverSrc = $cover ? admin_img($cover, 480) : ''; ?>
            <?php if ($coverSrc): ?>
              <img src="<?php echo e($coverSrc); ?>" alt="" loading="lazy">
            <?php else: ?>
              <?php echo icon('camera'); ?>
            <?php endif; ?>
          </a>
          <div class="album-card__body">
            <strong><?php echo e($album['albumName']); ?></strong>
            <span><?php echo (int) ($info['total'] ?? 0); ?> photographs</span>
            <div class="album-card__actions">
              <a class="cms-btn cms-btn--sm cms-btn--soft" href="media.php?album=<?php echo (int) $album['albumID']; ?>">Manage</a>
              <a class="cms-btn cms-btn--sm cms-btn--ghost" href="../gallery.php?q=<?php echo (int) $album['albumID']; ?>" target="_blank" rel="noopener">View</a>
              <form method="post" action="media.php" data-confirm="Delete “<?php echo e($album['albumName']); ?>” and all of its photographs? This cannot be undone.">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_album">
                <input type="hidden" name="album_id" value="<?php echo (int) $album['albumID']; ?>">
                <button class="cms-row-btn cms-row-btn--danger" type="submit" aria-label="Delete album"><?php echo icon('trash'); ?></button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="cms-card cms-empty">
      <?php echo icon('camera'); ?>
      <h3>No albums yet</h3>
      <p>Create the first album above, then upload photographs from a school event.</p>
    </div>
  <?php endif; ?>

<?php else: ?>
  <div class="cms-grid cms-grid--2 u-mb-2">
    <section class="cms-card cms-card--pad" id="upload">
      <h3 class="u-mt-0">Upload photographs</h3>
      <form method="post" action="media.php?album=<?php echo (int) $activeId; ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="upload">
        <input type="hidden" name="album_id" value="<?php echo (int) $activeId; ?>">
        <div class="cms-field">
          <label for="files">Choose photographs</label>
          <input id="files" type="file" name="files[]" accept="image/*" multiple required>
          <p class="cms-hint">Select several at once. JPG, PNG or WebP, up to 10 MB each.</p>
        </div>
        <button class="cms-btn u-mt-2" type="submit"><?php echo icon('upload'); ?>Upload to album</button>
      </form>
    </section>
    <section class="cms-card cms-card--pad">
      <h3 class="u-mt-0">Album settings</h3>
      <form method="post" action="media.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="rename_album">
        <input type="hidden" name="album_id" value="<?php echo (int) $activeId; ?>">
        <div class="cms-field">
          <label for="album_rename">Album name</label>
          <input id="album_rename" type="text" name="album_name" value="<?php echo e($activeAlbum['albumName']); ?>" required>
        </div>
        <button class="cms-btn cms-btn--ghost u-mt-2" type="submit">Save name</button>
      </form>
      <form method="post" action="media.php" class="u-mt-2" data-confirm="Delete this album and every photograph in it?">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="delete_album">
        <input type="hidden" name="album_id" value="<?php echo (int) $activeId; ?>">
        <button class="cms-btn cms-btn--danger cms-btn--sm" type="submit"><?php echo icon('trash'); ?>Delete album</button>
      </form>
    </section>
  </div>

  <?php if ($photos): ?>
    <div class="media-grid">
      <?php foreach ($photos as $photo): ?>
        <?php $src = media_url($photo['imgPath']); $srcThumb = admin_img($photo['imgPath'], 480); ?>
        <figure class="media-tile" style="margin:0;">
          <?php if ($srcThumb): ?>
            <img src="<?php echo e($srcThumb); ?>" alt="<?php echo e($photo['title']); ?>" loading="lazy">
          <?php else: ?>
            <span class="u-muted u-small" style="display:grid;place-items:center;height:100%;">Missing file</span>
          <?php endif; ?>
          <div class="media-tile__bar">
            <span class="u-small" style="color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e(basename((string) $photo['imgPath'])); ?></span>
            <form method="post" action="media.php" data-confirm="Remove this photograph?">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="action" value="delete_image">
              <input type="hidden" name="image_id" value="<?php echo (int) $photo['imgID']; ?>">
              <input type="hidden" name="album_id" value="<?php echo (int) $activeId; ?>">
              <button type="submit" aria-label="Delete photograph"><?php echo icon('trash'); ?></button>
            </form>
          </div>
        </figure>
      <?php endforeach; ?>
    </div>

    <section class="cms-card u-mt-2">
      <header class="cms-card__head">
        <div>
          <h3>Captions</h3>
          <p>Short descriptions help search engines and screen readers.</p>
        </div>
      </header>
      <div class="cms-card--pad">
        <?php foreach ($photos as $photo): ?>
          <form method="post" action="media.php" class="u-flex" style="padding:.45rem 0;border-bottom:1px solid var(--line);">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="caption">
            <input type="hidden" name="image_id" value="<?php echo (int) $photo['imgID']; ?>">
            <input type="hidden" name="album_id" value="<?php echo (int) $activeId; ?>">
            <span class="u-small u-muted" style="flex:0 0 180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e(basename((string) $photo['imgPath'])); ?></span>
            <input type="text" name="title" value="<?php echo e($photo['title']); ?>" placeholder="Add a caption…" aria-label="Caption">
            <button class="cms-btn cms-btn--sm cms-btn--ghost" type="submit">Save</button>
          </form>
        <?php endforeach; ?>
      </div>
    </section>
  <?php else: ?>
    <div class="cms-card cms-empty">
      <?php echo icon('camera'); ?>
      <h3>This album is empty</h3>
      <p>Use the upload box above to add the first photographs.</p>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?php admin_layout_end(); ?>
