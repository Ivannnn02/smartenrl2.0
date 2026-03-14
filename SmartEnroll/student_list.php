<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$rows = [];
$error = '';
$page = 1;
$perPage = 20;
$totalRows = 0;
$totalPages = 1;

try {
    $conn = new mysqli('127.0.0.1', 'root', '', 'smartenroll');
    $conn->set_charset('utf8mb4');

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) {
        $page = 1;
    }

    $countRes = $conn->query("SELECT COUNT(*) AS total FROM enrollments");
    $totalRows = (int)($countRes->fetch_assoc()['total'] ?? 0);
    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;
    $sql = "SELECT id, student_id, learner_lname, learner_fname, learner_mname, grade_level, street, barangay, municipality, province
            FROM enrollments
            ORDER BY id DESC
            LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $perPage, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMARTENROLL | Student List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="student_list.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="dashboard-page">

<main class="dashboard-main">
    <div class="dashboard-header student-header">
        <div class="student-header-left">
            <a href="dashboard.php" class="dashboard-link back-left">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="student-header-title">
                <h1>Student List</h1>
                <p>All enrolled students recorded in SMARTENROLL.</p>
                <div class="student-export">
                    <button type="button" class="export-btn print" id="printBtn"><i class="fa-solid fa-print"></i> Print</button>
                    <button type="button" class="export-btn excel" id="excelBtn"><i class="fa-solid fa-file-excel"></i> Excel</button>
                    <button type="button" class="export-btn pdf" id="pdfBtn"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                </div>
            </div>
        </div>
        <div class="student-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input id="studentSearch" type="text" placeholder="Search">
        </div>
    </div>

    <div class="student-list-card">
        <?php if ($error): ?>
            <div class="student-error">
                <strong>Unable to load students.</strong>
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php elseif (empty($rows)): ?>
            <div class="student-empty">
                <p>No student records found.</p>
            </div>
        <?php else: ?>
            <div class="student-table-wrap">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Grade Level</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                                $m = trim((string)($row['learner_mname'] ?? ''));
                                $mi = $m !== '' ? strtoupper(mb_substr($m, 0, 1)) . '.' : '';
                                $fullName = trim(
                                    ($row['learner_lname'] ?? '') . ', ' .
                                    ($row['learner_fname'] ?? '') . ' ' . $mi
                                );
                                $fullName = trim(preg_replace('/\s+/', ' ', $fullName), " ,");
                                $addressParts = array_filter([
                                    trim((string)($row['street'] ?? '')),
                                    trim((string)($row['barangay'] ?? '')),
                                    trim((string)($row['municipality'] ?? '')),
                                    trim((string)($row['province'] ?? ''))
                                ], fn($v) => $v !== '');
                                $address = implode(', ', $addressParts);
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_id'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($fullName !== '' ? $fullName : '—'); ?></td>
                                <td><?php echo htmlspecialchars($row['grade_level'] ?? ''); ?></td>
                                <td class="address-cell" title="<?php echo htmlspecialchars($address); ?>">
                                    <?php echo htmlspecialchars($address !== '' ? $address : '—'); ?>
                                </td>
                                <td>
                                    <div class="student-actions">
                                        <a href="student_view.php?id=<?php echo urlencode((string)($row['id'] ?? '')); ?>" class="action-btn view" title="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="student_edit.php?id=<?php echo urlencode((string)($row['id'] ?? '')); ?>" class="action-btn edit" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="student_delete.php?id=<?php echo urlencode((string)($row['id'] ?? '')); ?>" class="action-btn delete" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <a class="page-btn nav" href="?page=<?php echo max(1, $page - 1); ?>">&larr; Prev</a>
                    <?php
                        $start = max(1, $page - 2);
                        $end = min($totalPages, $page + 2);
                        if ($start > 1) {
                            echo '<a class="page-btn" href="?page=1">1</a>';
                            if ($start > 2) {
                                echo '<span class="page-ellipsis">...</span>';
                            }
                        }
                        for ($p = $start; $p <= $end; $p++) {
                            $active = $p === $page ? ' active' : '';
                            echo '<a class="page-btn' . $active . '" href="?page=' . $p . '">' . $p . '</a>';
                        }
                        if ($end < $totalPages) {
                            if ($end < $totalPages - 1) {
                                echo '<span class="page-ellipsis">...</span>';
                            }
                            echo '<a class="page-btn" href="?page=' . $totalPages . '">' . $totalPages . '</a>';
                        }
                    ?>
                    <a class="page-btn nav" href="?page=<?php echo min($totalPages, $page + 1); ?>">Next &rarr;</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon" id="deleteIconBox">
      <img src="assets/logo.png" alt="Logo" class="modal-logo" id="deleteLogo">
      <i class="fa-solid fa-triangle-exclamation" id="deleteIcon"></i>
    </div>
    <h3>Delete student?</h3>
    <p>This action cannot be undone.</p>
    <div class="modal-actions">
      <button type="button" class="modal-btn cancel" id="cancelDelete">Cancel</button>
      <a class="modal-btn confirm" id="confirmDelete" href="#">Delete</a>
    </div>
  </div>
</div>

<script>
  const studentSearch = document.getElementById('studentSearch');
  if (studentSearch) {
    studentSearch.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter') return;
      event.preventDefault();
      const query = studentSearch.value.toLowerCase();
      const rows = document.querySelectorAll('.student-table tbody tr');
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
      });
    });
  }

  function getTableData(excludeLastColumn = false) {
    const rows = [];
    const table = document.querySelector('.student-table');
    if (!table) return rows;
    let headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
    if (excludeLastColumn && headers.length) {
      headers = headers.slice(0, -1);
    }
    rows.push(headers);
    table.querySelectorAll('tbody tr').forEach(tr => {
      if (tr.style.display === 'none') return;
      let cols = Array.from(tr.querySelectorAll('td')).map(td => td.textContent.trim());
      if (excludeLastColumn && cols.length) {
        cols = cols.slice(0, -1);
      }
      rows.push(cols);
    });
    return rows;
  }

  function toCSV(rows) {
    return rows.map(r => r.map(c => `"${c.replace(/"/g, '""')}"`).join(',')).join('\n');
  }

  const printBtn = document.getElementById('printBtn');
  const excelBtn = document.getElementById('excelBtn');
  const pdfBtn = document.getElementById('pdfBtn');

  if (printBtn) {
    printBtn.addEventListener('click', () => {
      const table = document.querySelector('.student-table');
      if (!table) return;
      const clone = table.cloneNode(true);
      const actionIdx = clone.querySelectorAll('thead th').length - 1;
      clone.querySelectorAll('tr').forEach(row => {
        if (row.children[actionIdx]) {
          row.removeChild(row.children[actionIdx]);
        }
      });
      const w = window.open('', '_blank');
      if (!w) return;
      w.document.write('<html><head><title>Student List</title>');
      w.document.write('<style>body{font-family:Poppins,Arial,sans-serif;padding:24px;} h2{margin-bottom:12px;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #e5e7eb;padding:8px;text-align:left;font-size:12px;} th{background:#dbeafe;}</style>');
      w.document.write('</head><body>');
      w.document.write('<h2>Student List</h2>');
      w.document.write(clone.outerHTML);
      w.document.write('</body></html>');
      w.document.close();
      w.focus();
      w.print();
      w.close();
    });
  }

  if (excelBtn) {
    excelBtn.addEventListener('click', () => {
      const rows = getTableData(true);
      if (!rows.length) return;
      const csv = toCSV(rows);
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = 'student_list.csv';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    });
  }

  if (pdfBtn) {
    pdfBtn.addEventListener('click', () => {
      const rows = getTableData(true);
      if (!rows.length) return;
      if (window.jspdf && window.jspdf.jsPDF && window.jspdf.jsPDF.API && window.jspdf.jsPDF.API.autoTable) {
        const doc = new window.jspdf.jsPDF('l', 'pt', 'a4');
        doc.setFontSize(14);
        doc.text('Student List', 40, 40);
        doc.autoTable({
          head: [rows[0]],
          body: rows.slice(1),
          startY: 60,
          styles: { fontSize: 9, cellPadding: 4 }
        });
        doc.save('student_list.pdf');
      } else {
        // Fallback to print dialog if PDF library is unavailable.
        const table = document.querySelector('.student-table');
        if (!table) return;
        const w = window.open('', '_blank');
        if (!w) return;
        w.document.write('<html><head><title>Student List</title>');
        w.document.write('<style>body{font-family:Poppins,Arial,sans-serif;padding:24px;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #e5e7eb;padding:8px;text-align:left;font-size:12px;} th{background:#dbeafe;}</style>');
        w.document.write('</head><body>');
        w.document.write('<h2>Student List</h2>');
        w.document.write(table.outerHTML);
        w.document.write('</body></html>');
        w.document.close();
        w.focus();
        w.print();
        w.close();
      }
    });
  }

  document.querySelectorAll('.action-btn.delete').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const href = btn.getAttribute('href');
      const modal = document.getElementById('deleteModal');
      const confirmBtn = document.getElementById('confirmDelete');
      if (modal && confirmBtn) {
        confirmBtn.setAttribute('href', href);
        modal.classList.add('active');
        const iconBox = document.getElementById('deleteIconBox');
        if (iconBox) {
          iconBox.classList.remove('show-alert');
          setTimeout(() => {
            iconBox.classList.add('show-alert');
          }, 400);
        }
      }
    });
  });

  const deleteModal = document.getElementById('deleteModal');
  const cancelDelete = document.getElementById('cancelDelete');
  if (deleteModal && cancelDelete) {
    cancelDelete.addEventListener('click', () => {
      deleteModal.classList.remove('active');
    });
  }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
</body>
</html>
