<?php

session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

require '../configs/connect.php';
// AMBIL REPORTS SESUAI USER YG SEDANG LOGIN
$result = $conn->query("SELECT * FROM reports WHERE users_id = " . $_SESSION['user_id']);
$reports = $result->fetch_all(MYSQLI_ASSOC);
?>




?>


<?php
include('../includes/header-dashboard.php');
include('../includes/sidebar.php');

?>
   

   
       
    </div>
</div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            
<div class="page-heading">
    <h3>reports</h3>
</div> 
<div class="page-content"> 
    <section class="row">
       <div class="card">
                  
                    <div class="card-content">
                        <div class="card-body">
                            <!-- with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>JUDUL</th>
                                            <th>FOTO</th>
                                            <th>ISI</th>
                                            <th>STATUS</th>
                                            <th>RESPON</th>
                                        </tr>
                                    </thead>
                                     <?php foreach($reports as $result): ?>
                                    <tbody>
                                        <tr>
                                           <td class="text-bold-500"><?php echo $result['tite']; ?></td>
                                            <td class="text-bold-500"><img src="../uploads/<?php echo $result['image']; ?>" alt="<?php echo $result['tite']; ?>" width="100" /></td>
                                            <td class="text-bold-500"><?php echo $result['description']; ?></td>
                                           
                                            <td class="text-bold-500">
                                                <div>
                                                    <span class="badge bg-warning"><?php echo $result['status']; ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($result['status'] == 'responded'): ?>
                                                    <a class="btn btn-primary" href="reports-response.php?report_id=<?php echo $result['id']; ?>">Lihat Respon</a>
                                                    <?php else: ?>
                                                    <span class="text-muted">Belum ada respon</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                     <?php endforeach; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
</div>

           <?php
    include('../includes/footer.php');
           ?>

</body>

</html>