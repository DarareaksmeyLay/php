<?php

$host ='localhost';
$db = 'sv35_db';
$user = 'root';
$password ='123';

$connection_string = "mysql:host=$host;dbname=$db;charset=UTF8";
// try{
//     $pdo = new PDO($connection, $user,$password);
// }catch(PDOExceptopn $e){
//     echo $e->getMessage();
// }
$connection = new PDO($connection_string,$user,$password);

$sql = "SELECT * FROM student";

if($connection){
    $handler = $connection->query($sql);
    $data = $handler->fetchAll(PDO::FETCH_ASSOC);
    // foreach($data as $student){
    //     echo "Student id: $student[id] => $student[name] \n";
    // } 
}
 else{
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

        .badge-count {
            background: #eff6ff;
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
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
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Students</h2>
        <span class="badge-count"><?php echo count($data); ?> Total</span>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>ID</th>
                    <th>GPA</th>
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
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty-state">No student records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
</html>
<!--    -->