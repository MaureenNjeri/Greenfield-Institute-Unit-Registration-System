<?php
// admin/manage_units.php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_admin();

$base        = '/greenfield-registration-system';
$page_title  = 'Manage Units — Greenfield Institute';
$page_role   = 'admin';
$active_page = 'manage';

$success = '';
$error   = '';

// ── Handle POST ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_unit' || $action === 'edit_unit') {
        $unit_code   = strtoupper(trim($_POST['unit_code']   ?? ''));
        $unit_name   = trim($_POST['unit_name']   ?? '');
        $lecturer    = trim($_POST['lecturer']    ?? '');
        $year        = intval($_POST['year']        ?? 0);
        $semester    = intval($_POST['semester']    ?? 0);
        $credit_hours= intval($_POST['credit_hours']?? 3);
        $description = trim($_POST['description']  ?? '');

        if (!$unit_code || !$unit_name || $year < 1 || $semester < 1) {
            $error = 'Unit code, unit name, year, and semester are required.';
        } else {
            if ($action === 'add_unit') {
                // Check duplicate code
                $chk = $conn->prepare("SELECT id FROM units WHERE unit_code = ?");
                $chk->bind_param("s", $unit_code);
                $chk->execute();
                $chk->store_result();
                if ($chk->num_rows > 0) {
                    $error = "Unit code $unit_code already exists.";
                } else {
                    $ins = $conn->prepare("INSERT INTO units (unit_code, unit_name, lecturer, year, semester, credit_hours, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $ins->bind_param("sssiiis", $unit_code, $unit_name, $lecturer, $year, $semester, $credit_hours, $description);
                    if ($ins->execute()) {
                        $success = "Unit $unit_code added successfully.";
                    } else {
                        $error = 'Failed to add unit. Please try again.';
                    }
                }
            } else {
                // Edit
                $unit_id = intval($_POST['unit_id'] ?? 0);
                $upd = $conn->prepare("UPDATE units SET unit_code=?, unit_name=?, lecturer=?, year=?, semester=?, credit_hours=?, description=?, updated_at=NOW() WHERE id=?");
                $upd->bind_param("sssiiisi", $unit_code, $unit_name, $lecturer, $year, $semester, $credit_hours, $description, $unit_id);
                if ($upd->execute()) {
                    $success = "Unit $unit_code updated successfully.";
                } else {
                    $error = 'Failed to update unit. Please try again.';
                }
            }
        }
    }

    if ($action === 'delete_unit') {
        $unit_id   = intval($_POST['unit_id'] ?? 0);
        $unit_code = trim($_POST['unit_code'] ?? '');
        // Remove registrations first
        $del_reg = $conn->prepare("DELETE FROM registrations WHERE unit_id = ?");
        $del_reg->bind_param("i", $unit_id);
        $del_reg->execute();
        // Delete unit
        $del = $conn->prepare("DELETE FROM units WHERE id = ?");
        $del->bind_param("i", $unit_id);
        if ($del->execute()) {
            $success = "Unit $unit_code and all its registrations have been removed.";
        } else {
            $error = 'Failed to delete unit.';
        }
    }
}

// ── Fetch units grouped by year + semester ─────────────────
$all_units = [];
$res = $conn->query("SELECT * FROM units ORDER BY year ASC, semester ASC, unit_code ASC");
while ($row = $res->fetch_assoc()) {
    $all_units[$row['year']][$row['semester']][] = $row;
}

// Year colours to match design reference
$year_colors = [1 => '#1B4332', 2 => '#40916C', 3 => '#1B5E45', 4 => '#4A1942'];

include '../includes/header.php';
?>

<div class="page-hdr">
  <div class="container">
    <div class="flex-between flex-wrap gap12">
      <div>
        <h1>Manage Units</h1>
        <p>Add, edit, and organise units by year and semester</p>
      </div>
      <button class="btn btn-gold" onclick="openAddModal()">
        <i class="bi bi-plus-circle"></i> Add New Unit
      </button>
    </div>
  </div>
</div>

<div class="main-content">
<div class="container" style="padding:1.25rem">

  <?php if ($success): ?>
    <div class="alert alert-success mb16"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error mb16"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- Filter tabs -->
  <div class="card-sm mb16">
    <div class="flex-wrap gap8">
      <span style="font-size:.78rem;font-weight:600;color:var(--gray)">Filter by Year:</span>
      <div class="filter-tabs" id="year-tabs">
        <button class="ftab active" onclick="filterYear('all',this)">All Years</button>
        <button class="ftab" onclick="filterYear('1',this)">Year 1</button>
        <button class="ftab" onclick="filterYear('2',this)">Year 2</button>
        <button class="ftab" onclick="filterYear('3',this)">Year 3</button>
        <button class="ftab" onclick="filterYear('4',this)">Year 4</button>
      </div>
      &nbsp;
      <span style="font-size:.78rem;font-weight:600;color:var(--gray)">Semester:</span>
      <div class="filter-tabs" id="sem-tabs">
        <button class="ftab active" onclick="filterSem('all',this)">Both</button>
        <button class="ftab" onclick="filterSem('1',this)">Sem 1</button>
        <button class="ftab" onclick="filterSem('2',this)">Sem 2</button>
      </div>
      <input class="form-input" id="unit-search" placeholder="🔍 Search units…" style="flex:1;min-width:200px;padding:.35rem .85rem;font-size:.8rem" oninput="applySearch()"/>
    </div>
  </div>

  <!-- Units grouped by year/semester -->
  <?php if (empty($all_units)): ?>
    <div class="card">
      <div class="empty-state">
        <span class="ei"><i class="bi bi-journal-x"></i></span>
        <p>No units have been added yet.</p>
        <button class="btn btn-primary btn-sm" onclick="openAddModal()"><i class="bi bi-plus-circle"></i> Add Your First Unit</button>
      </div>
    </div>
  <?php else: ?>

    <?php for ($yr = 1; $yr <= 4; $yr++):
      if (!isset($all_units[$yr])) continue;
      $color = $year_colors[$yr] ?? '#2D6A4F';
    ?>
      <div class="section-label year-section" data-year="<?= $yr ?>" style="margin-top:<?= $yr > 1 ? '1.5rem' : '0' ?>">
        YEAR <?= $yr ?>
      </div>
      <div class="grid2 mb16 year-grid" data-year="<?= $yr ?>">
        <?php for ($sem = 1; $sem <= 2; $sem++):
          if (!isset($all_units[$yr][$sem])) continue;
          $units_in_sem = $all_units[$yr][$sem];
        ?>
          <div class="sem-card" data-year="<?= $yr ?>" data-sem="<?= $sem ?>">
            <div class="sem-card-hdr" style="background:<?= $color ?>">
              <h3><i class="bi bi-calendar3"></i> Semester <?= $sem ?></h3>
              <div class="flex gap6">
                <span class="badge-white"><?= count($units_in_sem) ?> units</span>
                <span class="badge-white">45 hrs ea.</span>
              </div>
            </div>
            <div class="sem-card-body">
              <?php foreach ($units_in_sem as $u): ?>
                <div class="unit-row" data-search="<?= strtolower($u['unit_code'].' '.$u['unit_name'].' '.$u['lecturer']) ?>">
                  <div class="unit-row-left">
                    <div class="unit-row-code"><?= htmlspecialchars($u['unit_code']) ?></div>
                    <div class="unit-row-name"><?= htmlspecialchars($u['unit_name']) ?></div>
                    <div class="unit-row-meta"><?= htmlspecialchars($u['lecturer'] ?: 'TBA') ?> &middot; 45 hrs &middot; <?= $u['credit_hours'] ?> cr.</div>
                  </div>
                  <div class="unit-row-right">
                    <button class="btn btn-edit btn-sm" onclick="openEditModal(<?= $u['id'] ?>, '<?= addslashes($u['unit_code']) ?>', '<?= addslashes($u['unit_name']) ?>', '<?= addslashes($u['lecturer']) ?>', <?= $u['year'] ?>, <?= $u['semester'] ?>, <?= $u['credit_hours'] ?>, '<?= addslashes($u['description'] ?? '') ?>')">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form method="POST" style="margin:0" onsubmit="return confirm('Delete <?= addslashes($u['unit_code']) ?>? This will also remove all student registrations for this unit.')">
                      <input type="hidden" name="action" value="delete_unit"/>
                      <input type="hidden" name="unit_id" value="<?= $u['id'] ?>"/>
                      <input type="hidden" name="unit_code" value="<?= htmlspecialchars($u['unit_code']) ?>"/>
                      <button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    <?php endfor; ?>

  <?php endif; ?>

</div>
</div>

<!-- ── ADD / EDIT UNIT MODAL ─────────────────────────────── -->
<div class="modal-overlay" id="unit-modal" onclick="closeModalOutside(event,'unit-modal')">
  <div class="modal">
    <div class="modal-hdr">
      <h3 id="modal-title"><i class="bi bi-plus-circle" style="color:var(--g)"></i> Add New Unit</h3>
      <button class="modal-close" onclick="closeModal('unit-modal')"><i class="bi bi-x-lg"></i></button>
    </div>
    <form method="POST">
      <div class="modal-body">
        <input type="hidden" name="action" id="m-action" value="add_unit"/>
        <input type="hidden" name="unit_id" id="m-unit-id" value=""/>

        <div class="grid2" style="gap:.75rem">
          <div class="form-group">
            <label class="form-label">Unit Code</label>
            <input class="form-input" type="text" name="unit_code" id="m-code" placeholder="e.g. ICS2201" style="text-transform:uppercase"/>
          </div>
          <div class="form-group">
            <label class="form-label">Credit Hours</label>
            <input class="form-input" type="number" name="credit_hours" id="m-credits" value="3" min="1" max="10"/>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Unit Name</label>
          <input class="form-input" type="text" name="unit_name" id="m-name" placeholder="e.g. Internet Application Programming"/>
        </div>

        <div class="form-group">
          <label class="form-label">Lecturer <span class="opt">(optional)</span></label>
          <input class="form-input" type="text" name="lecturer" id="m-lecturer" placeholder="e.g. Ms. Priscilla Ouma"/>
        </div>

        <div class="grid2" style="gap:.75rem">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Year</label>
            <select class="form-select" name="year" id="m-year">
              <option value="1">Year 1</option>
              <option value="2">Year 2</option>
              <option value="3">Year 3</option>
              <option value="4">Year 4</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Semester</label>
            <select class="form-select" name="semester" id="m-semester">
              <option value="1">Semester 1</option>
              <option value="2">Semester 2</option>
            </select>
          </div>
        </div>

        <div style="margin-bottom:.85rem"></div>
        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Description <span class="opt">(optional)</span></label>
          <textarea class="form-textarea" name="description" id="m-desc" rows="2" placeholder="Brief unit description…"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('unit-modal')">Cancel</button>
        <button type="submit" class="btn btn-primary" id="m-submit-btn"><i class="bi bi-check-circle"></i> Save Unit</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
let activeYear = 'all';
let activeSem  = 'all';

function filterYear(val, btn) {
  activeYear = val;
  document.getElementById('year-tabs').querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  applyFilters();
}

function filterSem(val, btn) {
  activeSem = val;
  document.getElementById('sem-tabs').querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  applyFilters();
}

function applySearch() { applyFilters(); }

function applyFilters() {
  const q = document.getElementById('unit-search').value.toLowerCase();

  // Filter sem cards
  document.querySelectorAll('.sem-card').forEach(card => {
    const cy = card.dataset.year;
    const cs = card.dataset.sem;
    const yearMatch = activeYear === 'all' || cy === activeYear;
    const semMatch  = activeSem  === 'all' || cs === activeSem;
    card.style.display = (yearMatch && semMatch) ? '' : 'none';
  });

  // Filter rows within visible cards
  document.querySelectorAll('.unit-row').forEach(row => {
    if (!q) { row.style.display = ''; return; }
    const txt = row.dataset.search || row.textContent.toLowerCase();
    row.style.display = txt.includes(q) ? '' : 'none';
  });

  // Hide year sections with no visible cards
  document.querySelectorAll('.year-section').forEach(lbl => {
    const yr   = lbl.dataset.year;
    const grid = document.querySelector(`.year-grid[data-year="${yr}"]`);
    if (!grid) return;
    const yearMatch  = activeYear === 'all' || yr === activeYear;
    const hasVisible = [...grid.querySelectorAll('.sem-card')].some(c => c.style.display !== 'none');
    const show = yearMatch && hasVisible;
    lbl.style.display  = show ? '' : 'none';
    grid.style.display = show ? '' : 'none';
  });
}

function openAddModal() {
  document.getElementById('m-action').value  = 'add_unit';
  document.getElementById('m-unit-id').value = '';
  document.getElementById('m-code').value    = '';
  document.getElementById('m-name').value    = '';
  document.getElementById('m-lecturer').value= '';
  document.getElementById('m-credits').value = '3';
  document.getElementById('m-year').value    = '1';
  document.getElementById('m-semester').value= '1';
  document.getElementById('m-desc').value    = '';
  document.getElementById('modal-title').innerHTML = '<i class="bi bi-plus-circle" style="color:var(--g)"></i> Add New Unit';
  document.getElementById('m-submit-btn').innerHTML= '<i class="bi bi-check-circle"></i> Save Unit';
  document.getElementById('unit-modal').classList.add('open');
}

function openEditModal(id, code, name, lecturer, year, sem, credits, desc) {
  document.getElementById('m-action').value   = 'edit_unit';
  document.getElementById('m-unit-id').value  = id;
  document.getElementById('m-code').value     = code;
  document.getElementById('m-name').value     = name;
  document.getElementById('m-lecturer').value = lecturer;
  document.getElementById('m-credits').value  = credits;
  document.getElementById('m-year').value     = year;
  document.getElementById('m-semester').value = sem;
  document.getElementById('m-desc').value     = desc;
  document.getElementById('modal-title').innerHTML = `<i class="bi bi-pencil-square" style="color:var(--blue)"></i> Edit Unit — ${code}`;
  document.getElementById('m-submit-btn').innerHTML= '<i class="bi bi-check-circle"></i> Update Unit';
  document.getElementById('unit-modal').classList.add('open');
}

function closeModal(id)           { document.getElementById(id).classList.remove('open'); }
function closeModalOutside(e, id) { if (e.target.id === id) closeModal(id); }
</script>