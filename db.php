<?php

$conn = mysqli_connect("localhost","root","","movie_booking_system");

if(!$conn)
{
    die("Connection Failed");
}

// Fetch Global Admin Profile
$admin_name = "CineAdmin";
$admin_avatar = "";

$profile_sql = "SELECT name, avatar FROM admin_profile WHERE id=1";
$profile_res = mysqli_query($conn, $profile_sql);
if ($profile_res && $row = mysqli_fetch_assoc($profile_res)) {
    $admin_name = $row['name'];
    $admin_avatar = $row['avatar'];
}
?>