<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'student_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$action = $_GET['action'] ?? '';
$message = '';
$editStudent = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $roll = $_POST['roll'];
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $age = $_POST['age'];
        $city = $_POST['city'];
        
        $sql = "INSERT INTO students VALUES ('$roll', '$name', '$gender', '$age', '$city')";
        if ($conn->query($sql)) $message = "Student added successfully!";
        else $message = "Error: " . $conn->error;
    }
    
    if (isset($_POST['update'])) {
        $roll = $_POST['roll'];
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $age = $_POST['age'];
        $city = $_POST['city'];
        
        $sql = "UPDATE students SET name='$name', gender='$gender', age='$age', city='$city' WHERE roll='$roll'";
        if ($conn->query($sql)) $message = "Student updated successfully!";
        else $message = "Error: " . $conn->error;
    }
    
    if (isset($_POST['delete'])) {
        $roll = $_POST['roll'];
        $sql = "DELETE FROM students WHERE roll = '$roll'";
        if ($conn->query($sql)) $message = "Student deleted!";
        else $message = "Error: " . $conn->error;
    }
}

if (isset($_GET['edit'])) {
    $roll = $_GET['edit'];
    $result_edit = $conn->query("SELECT * FROM students WHERE roll = '$roll'");
    $editStudent = $result_edit->fetch_assoc();
}

$search = $_GET['search'] ?? '';
$searchType = $_GET['searchType'] ?? 'roll';

if ($search) {
    $sql = "SELECT * FROM students WHERE $searchType LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM students";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        h2 { color: #555; margin-top: 20px; margin-bottom: 15px; }
        .message { padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-section { background: #f9f9f9; padding: 20px; border-radius: 6px; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; margin-right: 5px; }
        button:hover { background: #0056b3; }
        .search-section { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-section input { flex: 1; }
        .search-section select { width: 150px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #007bff; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
        .delete-btn { background: #dc3545; padding: 6px 12px; font-size: 12px; }
        .delete-btn:hover { background: #c82333; }
        .edit-btn { background: #28a745; padding: 6px 12px; font-size: 12px; }
        .edit-btn:hover { background: #218838; }
        .cancel-btn { background: #6c757d; }
        .cancel-btn:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Management System</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'Error') ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <h2><?php echo $editStudent ? 'Edit Student' : 'Add New Student'; ?></h2>
            <form method="POST">
                <div class="form-group">
                    <label>Roll Number:</label>
                    <input type="number" name="roll" value="<?php echo $editStudent['roll'] ?? ''; ?>" <?php echo $editStudent ? 'readonly' : 'required'; ?>>
                </div>
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" value="<?php echo $editStudent['name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender">
                        <option <?php echo ($editStudent['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option <?php echo ($editStudent['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option <?php echo ($editStudent['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Age:</label>
                    <input type="number" name="age" value="<?php echo $editStudent['age'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>City:</label>
                    <input type="text" name="city" value="<?php echo $editStudent['city'] ?? ''; ?>">
                </div>
                <button type="submit" name="<?php echo $editStudent ? 'update' : 'add'; ?>">
                    <?php echo $editStudent ? 'Update Student' : 'Add Student'; ?>
                </button>
                <?php if ($editStudent): ?>
                    <button type="button" class="cancel-btn" onclick="location.href='index.php'">Cancel</button>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="search-section">
            <input type="text" id="searchInput" placeholder="Search...">
            <select id="searchType">
                <option value="roll">Search by Roll</option>
                <option value="name">Search by Name</option>
                <option value="gender">Search by Gender</option>
                <option value="age">Search by Age</option>
                <option value="city">Search by City</option>
            </select>
            <button onclick="search()">Search</button>
            <button onclick="location.href='index.php'" style="background: #6c757d;">Clear</button>
        </div>
        
        <h2>Students List</h2>
        <table>
            <tr>
                <th>Roll</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>City</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['roll']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['age']; ?></td>
                <td><?php echo $row['city']; ?></td>
                <td>
                    <a href="index.php?edit=<?php echo $row['roll']; ?>" style="text-decoration:none;">
                        <button class="edit-btn">Edit</button>
                    </a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="roll" value="<?php echo $row['roll']; ?>">
                        <button type="submit" name="delete" class="delete-btn" onclick="return confirm('Delete this student?')">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    
    <script>
        function search() {
            const searchInput = document.getElementById('searchInput').value;
            const searchType = document.getElementById('searchType').value;
            if (searchInput) {
                window.location.href = `index.php?search=${searchInput}&searchType=${searchType}`;
            }
        }
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') search();
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
