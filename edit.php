<?php

include 'database.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $image = $post['image'];

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image = uniqid() . '.' . $ext;
            if (!is_dir('uploads')) {
                mkdir('uploads');
            }
            if (move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image")) {
                // Optionally delete old image file
                if ($post['image'] && file_exists("uploads/" . $post['image'])) {
                    unlink("uploads/" . $post['image']);
                }
            } else {
                $error = "Image upload failed.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("UPDATE posts SET title=?, category=?, content=?, image=? WHERE id=?");
        $stmt->execute([$title, $category, $content, $image, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Post</h1>
    <?php if ($error): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required><br>
        <input type="text" name="category" value="<?php echo htmlspecialchars($post['category']); ?>"><br>
        <textarea name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea><br>
        <?php if ($post['image']): ?>
            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" width="150"><br>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*"><br>
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Back to Blog</a>