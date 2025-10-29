<?php

session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

require '../configs/connect.php';

// fitur search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
if (!empty($search)) {
    $safesearch = $conn->real_escape_string($search);
    $where = "WHERE nama LIKE '%$safesearch%' OR email LIKE '%$safesearch%' OR role LIKE '%$safesearch%'";
}

// Select users (was selecting reports)
$result = $conn->query("SELECT * FROM users $where ORDER BY id DESC");
$users = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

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
    <h3>user</h3>
</div> 
<div class="page-content"> 
    <section class="row">
   <div class="card">
                   
                    <div class="card-content">
                        <div class="card-body">
                             <!-- Form Search -->
                                    <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                                    <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, email, atau role..." value="<?php echo htmlspecialchars($search); ?>">
                                    <button type="submit" class="btn btn-primary">Cari</button>
                                    </form>
                           
                            <!-- Table with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>NAMA</th>
                                            <th>EMAIL</th>
                                            <th>ROLE</th>
                                            <th>AKSI</th>
                                        </tr>
                                    </thead>

                                    <?php if (empty($users)): ?>
                                    <tbody>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">data tidak ditemukan.</td>
                                        </tr>
                                    </tbody>
                                    <?php else: ?>
                                    <tbody>
                                        <?php foreach($users as $u): ?>
                                        <tr>
                                            <td class="text-bold-500"><?= htmlspecialchars($u['nama']) ?></td>
                                            <td><?= htmlspecialchars($u['email']) ?></td>
                                            <td class="text-bold-500"><?= htmlspecialchars($u['role']) ?></td>
                                            <td class="text-bold-500">
                                                <a href="user-delete.php?id=<?= urlencode($u['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">DELETE</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <?php endif; ?>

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
