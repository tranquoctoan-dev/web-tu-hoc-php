<?php
    include 'include/db.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        session_start();
        
        if (!isset($_SESSION['id'])) {
            header("Location: login.php?login_msg=Vui lòng đăng nhập để đăng bài.");
            exit();
        }
    
        $category = mysqli_real_escape_string($con, $_POST['category']);
        $news = mysqli_real_escape_string($con, $_POST['news']);
        $postDate = mysqli_real_escape_string($con, $_POST['postDate']); // Lấy ngày đăng từ form
        $userID = $_SESSION['id'];
    
        $query = "INSERT INTO news (userID, category, news, issueDate) VALUES ('$userID', '$category', '$news', '$postDate')";
        
        if (mysqli_query($con, $query)) {
            header("Location: index.php?msg=Đăng bài thành công!");
        } else {
            echo "Lỗi: " . mysqli_error($con);
        }
    
        mysqli_close($con);
    }
    
?>