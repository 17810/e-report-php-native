<?php
require '../configs/connect.php';

// buat variabel yg menampung id
$id = $_GET['id'];

// buat method untuik menghapus data
if (isset($id)) {
    // query untuk menghapus data berdasarkan id
    $conn->query("DELETE FROM users WHERE id = $id");
   
    // cek apakah data berhasil dihapus
     if (mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('data berhasil dihapus');
                document.location.href = 'index.php';
              </script>";
     } else {
                echo "<script>
                alert('data gagal dihapus');
              </script>";
               echo "<br>";
               echo mysqli_error($conn);
      }
      header('Location: user-management.php');
      exit;
    }
?>