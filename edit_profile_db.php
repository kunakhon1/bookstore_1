<?php
session_start();
include('connect.php');

if (isset($_POST['update_profile'])) {
    $id = $_SESSION['customer_id'];

    $name = mysqli_real_escape_string($conn, $_POST['Name']);
    $surname = mysqli_real_escape_string($conn, $_POST['Surname']);
    $tel = mysqli_real_escape_string($conn, $_POST['Tel']);
    $house_no = mysqli_real_escape_string($conn, $_POST['House_no']);
    $sub_district = mysqli_real_escape_string($conn, $_POST['Sub_district']);
    $district = mysqli_real_escape_string($conn, $_POST['District']);
    $province = mysqli_real_escape_string($conn, $_POST['Province']);
    $postcode = mysqli_real_escape_string($conn, $_POST['Postcode']);

    $sql = "UPDATE customer SET 
            Name = '$name', 
            Surname = '$surname', 
            Tel = '$tel',
            House_no = '$house_no',
            Sub_district = '$sub_district',
            District = '$district',
            Province = '$province',
            Postcode = '$postcode'
            WHERE Customer_ID = '$id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['customer_name'] = $name;
        echo "<script>alert('บันทึกข้อมูลเรียบร้อยแล้ว'); window.location.href = 'edit_profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("location: index.php");
}
