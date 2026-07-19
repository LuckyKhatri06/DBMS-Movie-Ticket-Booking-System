<?php
include 'db.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $avatar_path = "";

    // Handle File Upload
    if (isset($_FILES['admin_avatar']) && $_FILES['admin_avatar']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'assets/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_info = pathinfo($_FILES['admin_avatar']['name']);
        $ext = strtolower($file_info['extension']);
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed_ext)) {
            // Generate a unique name
            $new_filename = 'admin_avatar_' . time() . '.' . $ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($_FILES['admin_avatar']['tmp_name'], $destination)) {
                $avatar_path = $new_filename; // Just save the filename
            }
        }
    }

    if (!empty($avatar_path)) {
        // Update both name and avatar
        $sql = "UPDATE admin_profile SET name='$name', avatar='$avatar_path' WHERE id=1";
    } else {
        // Update only name
        $sql = "UPDATE admin_profile SET name='$name' WHERE id=1";
    }

    if (mysqli_query($conn, $sql)) {
        // Fetch the updated row to return it
        $res = mysqli_query($conn, "SELECT name, avatar FROM admin_profile WHERE id=1");
        $row = mysqli_fetch_assoc($res);

        echo json_encode([
            "status" => "success", 
            "name" => $row['name'], 
            "avatar" => $row['avatar']
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>
