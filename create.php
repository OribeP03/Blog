
<?php
include 'database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $image = '';

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image = uniqid() . '.' . $ext;
            if (!is_dir('uploads')) {
                mkdir('uploads');
            }
            if (move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image")) {
                // Success
            } else {
                $error = "Image upload failed.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("INSERT INTO posts (title, category, content, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $category, $content, $image]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Create New Post</h1>
    <?php if ($error): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Title" required><br>
        <input type="text" name="category" placeholder="Category"><br>
        <textarea name="content" placeholder="Content" required></textarea><br>
        <input type="file" name="image" accept="image/*"><br>
        <button type="submit">Create</button>
    </form>
    <a href="index.php">Back to Blog</a>
</body>
</html>