<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

// Handle New Project Addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_project'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $tags = trim($_POST['tags']);

    if (!empty($title) && !empty($description)) {
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, category, tags) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $category, $tags]);
        header('Location: dashboard.php?msg=added');
        exit;
    }
}

// Handle Project Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: dashboard.php?msg=deleted');
    exit;
}

// Fetch existing projects
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();

// Fetch contact messages (if contact_messages table exists)
try {
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) {
    $messages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Portfolio Control Center</title>
    <link rel="stylesheet" href="../portfolio.css">
    <style>
        .container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left; }
        .table-custom th, .table-custom td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .form-grid { display: grid; gap: 15px; margin-bottom: 30px; }
        .form-grid input, .form-grid select, .form-grid textarea {
            padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05); color: #fff; width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Admin Control Panel</h2>
            <a href="logout.php" class="btn btn-secondary" style="padding: 6px 15px;">Logout</a>
        </div>

        <!-- Add Project Form -->
        <div class="glass-card" style="padding: 25px; margin-top: 20px;">
            <h3>Add New Project</h3>
            <form method="POST" class="form-grid">
                <input type="text" name="title" placeholder="Project Title" required>
                <textarea name="description" placeholder="Project Description" rows="3" required></textarea>
                <select name="category">
                    <option value="web">Web Dev</option>
                    <option value="ai">AI / Machine Learning</option>
                </select>
                <input type="text" name="tags" placeholder="Tags (comma separated, e.g. Python, PHP, MySQL)">
                <button type="submit" name="add_project" class="btn btn-primary">Publish Project</button>
            </form>
        </div>

        <!-- Existing Projects Table -->
        <div class="glass-card" style="padding: 25px; margin-top: 30px;">
            <h3>Manage Projects</h3>
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Tags</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['title']); ?></td>
                            <td><?= htmlspecialchars($p['category']); ?></td>
                            <td><?= htmlspecialchars($p['tags']); ?></td>
                            <td>
                                <a href="dashboard.php?delete=<?= $p['id']; ?>" onclick="return confirm('Delete this project?');" style="color: #ef4444; text-decoration: none;">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>