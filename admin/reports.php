<?php

session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

require '../configs/connect.php';

// konfigurasi untuk  pagination
$limit = 5; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

// fitur search
$search= isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
if (!empty($search)) {
    $safesearch = $conn->real_escape_string($search);
    $where = "WHERE guest_name LIKE '%$safesearch%' OR tite LIKE '%$safesearch%' ";
}

// hitung total data untuk pagination
$total_result = $conn->query("SELECT COUNT(*) AS total FROM reports $where");
$total_row = $total_result->fetch_assoc();
$total_reports = $total_row['total'];
$total_pages = ceil($total_reports / $limit);



$result = $conn->query("SELECT * FROM reports $where ORDER BY id DESC LIMIT $start, $limit");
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
                    <div class="card-header">
                        <h4 class="card-title">Table with outer spacing</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <!-- Form Search -->
                                    <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                                    <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, judul, atau isi..." value="<?php echo htmlspecialchars($search); ?>">
                                    <button type="submit" class="btn btn-primary">Cari</button>
                                    </form>

                            <!-- Table with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>NAMA</th>
                                            <th>TITLE</th>
                                            <th>IMAGE</th>
                                            <th>DESCRIPTION</th>
                                            <th>STATUS</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php if (empty($reports)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">data tidak ditemukan.</td>
                                        </tr>
                                        <?php elseif (!empty($reports) ): ?>
                                             <?php foreach($reports as $r): ?>
                                       
                                        <tr>
                                            <td class="text-bold-500"><?php echo $r['guest_name']; ?></td>
                                            <td class="text-bold-500"><?php echo $r['tite']; ?></td>
                                            <td class="text-bold-500"><img src="../uploads/<?php echo $r['image']; ?>" alt="<?php echo $r['tite']; ?>" width="100" /></td>
                                            <td class="text-bold-500"><?php echo $r['description']; ?></td>
                                           
                                            <td class="text-bold-500">
                                                <div>
                                                    <span class="badge bg-warning"><?php echo $r['status']; ?></span>
                                                </div>
                                            </td>
                                            <td class="text-bold-500">
                                                <a class="btn btn-primary" href="report-responses.php?reports_id=<?php echo $r['id']; ?>">RESPONSES</a>
                                            </td>
                                        </tr>
                                       
                                    </tbody>
                                     <?php endforeach; ?>
                                      <?php endif; ?>
                                </table>
                                <!-- Pagination -->
                                 <?php if ($total_pages > 1): ?>
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination justify-content-center mt-4">
                                            <?php if ($page > 1): ?>
                                        <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?= urlencode($search); ?>">Previous</a>
                                        </li>
                                        <?php endif; ?>
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?= urlencode($search); ?>"><?php echo $i; ?></a>
                                        </li>
                                        <?php endfor; ?>
                                        <?php if ($page < $total_pages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?= urlencode($search); ?>">Next</a>
                                        </li>
                                        <?php endif; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>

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