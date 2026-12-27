<?php
$host = 'localhost';
$port = '5432';
$db = 'postgres';
$user = 'postgres';
$password = 'smey123'; // Update to match your PostgreSQL password

$connection_string = "pgsql:host=$host;port=$port;dbname=$db";
// try{
//     $pdo = new PDO($connection_string, $user, $password);
// }catch(PDOException $e){
//     echo $e->getMessage();
// }
$connection = new PDO($connection_string, $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Handle Add, Update, and Delete actions
// Handle Add, Update, and Delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $connection) {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $gpa = $_POST['gpa'] ?? 0;
        if ($name !== '' && $email !== '') {
            $stmt = $connection->prepare(
                "INSERT INTO student (name, email, gpa) VALUES (:name, :email, :gpa)"
            );
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':gpa' => $gpa,
            ]);
        }
    } elseif ($action === 'update') {
        $id = $_POST['id'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $gpa = $_POST['gpa'] ?? 0;
        if ($id !== '' && $name !== '') {
            $stmt = $connection->prepare(
                "UPDATE student SET name = :name, gpa = :gpa WHERE id = :id"
            );
            $stmt->execute([
                ':name' => $name,
                ':gpa' => $gpa,
                ':id' => $id,
            ]);
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if ($id !== '') {
            $stmt = $connection->prepare("DELETE FROM student WHERE id = :id");
            $stmt->execute([':id' => $id]);
        }
    }

    // Redirect to avoid resubmitting form on page refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


$sql = "SELECT * FROM student ORDER BY id ASC";

if ($connection) {
    $handler = $connection->query($sql);
    $data = $handler->fetchAll(PDO::FETCH_ASSOC);
    // foreach($data as $student){
    //     echo "Student id: $student[id] => $student[name] \n";
    // }
} else {
    echo "connection failed!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --primary: #2563eb;
            --hover: #f8fafc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge-count {
            background: #eff6ff;
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .btn-add {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-edit {
            background: #fef3c7;
            color: #d97706;
            padding: 5px 10px;
            font-size: 0.8rem;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
            padding: 5px 10px;
            font-size: 0.8rem;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: var(--text);
        }

        .actions-cell {
            display: flex;
            gap: 8px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #f9fafb;
            border-bottom: 1px solid var(--border);
        }

        th {
            padding: 14px 24px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        td {
            padding: 14px 24px;
            font-size: 0.95rem;
            border-bottom: 1px solid var(--border);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: var(--hover);
        }

        .student-id {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .gpa-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.85rem;
            background: #ecfdf5;
            color: #059669;
        }

        .empty-state {
            text-align: center;
            padding: 32px;
            color: var(--muted);
        }

        /* Modal styles */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: var(--card);
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .modal h3 {
            margin-bottom: 16px;
            font-size: 1.15rem;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--muted);
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Students</h2>
        <div class="header-actions">
            <span class="badge-count"><?php echo count($data); ?> Total</span>
            <button type="button" class="btn btn-add" onclick="openAddModal()">+ Add Student</button>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>ID</th>
                    <th>GPA</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data)): ?>
                    <?php foreach ($data as $index => $row): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($row["name"]); ?></strong></td>
                            <td class="student-id">#<?php echo htmlspecialchars($row["id"]); ?></td>
                            <td>
                                <span class="gpa-pill">
                                    <?php echo number_format((float)$row["gpa"], 2); ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <button type="button" class="btn btn-edit"
                                        onclick="openEditModal('<?php echo htmlspecialchars($row['id'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['gpa'], ENT_QUOTES); ?>')">
                                        Update
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                        <button type="submit" class="btn btn-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">No student records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Update Modal -->
<div class="modal-overlay" id="studentModal">
    <div class="modal">
        <h3 id="modalTitle">Add Student</h3>
        <form method="POST">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="studentId">

            <!-- <div class="form-group">
                <label for="studentName">Name</label>
                <input type="text" id="studentName" name="name" required placeholder="Enter student name">
            </div>

            <div class="form-group">
                <label for="studentGpa">GPA</label>
                <input type="number" step="0.01" min="0" max="4" id="studentGpa" name="gpa" required placeholder="e.g. 3.50">
            </div> -->
            <div class="form-group">
                <label for="studentName">Name</label>
                <input type="text" id="studentName" name="name" required placeholder="Enter student name">
            </div>

            <div class="form-group">
                <label for="studentEmail">Email</label>
                <input type="email" id="studentEmail" name="email" required placeholder="e.g. student@gmail.com">
            </div>

            <div class="form-group">
                <label for="studentGpa">GPA</label>
                <input type="number" step="0.01" min="0" max="4" id="studentGpa" name="gpa" required placeholder="e.g. 3.50">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-add" id="submitBtn">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('studentModal');
    const modalTitle = document.getElementById('modalTitle');
    const formAction = document.getElementById('formAction');
    const studentId = document.getElementById('studentId');
    const studentName = document.getElementById('studentName');
    const studentGpa = document.getElementById('studentGpa');
    const submitBtn = document.getElementById('submitBtn');
    const studentEmail = document.getElementById('studentEmail');

    function openAddModal() {
        modalTitle.textContent = 'Add Student';
        formAction.value = 'add';
        studentId.value = '';
        studentName.value = '';
        studentGpa.value = '';
        submitBtn.textContent = 'Add';
        modal.classList.add('active');
    }
    

    function openEditModal(id, name, gpa) {
        modalTitle.textContent = 'Update Student';
        formAction.value = 'update';
        studentId.value = id;
        studentName.value = name;
        studentGpa.value = gpa;
        submitBtn.textContent = 'Update';
        modal.classList.add('active');
    }

    function closeModal() {
        modal.classList.remove('active');
    }

    // Close modal when clicking outside the box
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
</script>

</body>
</html>
<!--    -->
