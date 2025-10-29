<?php
session_start();
require '../configs/connect.php';

$id = $_GET['report_id'];

$query = "SELECT r.id, r.tite, r.description, r.image, r.status, res.response FROM 
reports r LEFT JOIN response res ON r.id = res.repots_id WHERE r.id = $id AND r.users_id = " . $_SESSION['user_id'];

$result = $conn->query($query);
$report = $result->fetch_assoc();
?>

<?php
include('../includes/header-dashboard.php');
include('../includes/sidebar.php');

?>
   </div>
   </div>
   <div class="" id="main">
         <header class="mb-3">
             
         </header>
         <div class="page-head">
           <h3>Response Pengaduan</h3>
         </div>
         <div class="page-content">
           <section class="row">
               <div class="card">
                    <div class="card-header">
                        <h4><?= htmlspecialchars($report['TITLE']) ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h4>foto</h4>
                            <img src="../uploads/<?= htmlspecialchars($report['IMAGE']) ?>" alt="" width="200">

                        </div>
                        <div class="mb-3">
                            <h4>isi pengaduan</h4>
                            <p><?= htmlspecialchars($report['DESCRIPTION']) ?></p>
                        </div>
                        <hr>
                        <h3>respon admin</h3>
                        <div class="alert alert-success">
                            <p><?= htmlspecialchars($report['response']) ?></p>
                        </div>
                        <a href="reports.php" class="btn btn-secondary mt-3">Kembali ke pengaduan</a>
                    </div>
               </div>
            </section>
         </div>
   </div>

   <?php
   include ('../includes/footer.php');