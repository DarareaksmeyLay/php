<!-- <?php 
require(app.php);
$sql = "SELECT * FROM student";
$handler = $conn->query(sql);
$result = $handler->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Table</title>
</head>
<body>
    <h2>Student : </h2>
    <table border=1>
        <thead>
            <tr>
                <td>No.</td>
                <td>Name</td>
                <td>ID</td>
                <td>GPA</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach($result as $row): ?>
                <tr>
                    <td><?php echo $row["id"];?></td>
                </tr> 
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html> -->