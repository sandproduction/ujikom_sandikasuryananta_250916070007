<?php
include('connection.php');

$queryAll = 'select * from customer';
$allData = mysqli_query($conn, $queryAll);

if(isset($_POST['submit']) && !empty($_POST['nama_customer']) && !empty($_POST['alamat']) && !empty($_POST['telp']) && !empty($_POST['fax'])&& !empty($_POST['email'])){
    $nama=$_POST['nama_customer'];
    $alamat=$_POST['alamat'];
    $telp=str_replace(' ', '', $_POST['telp']);
    $fax=str_replace(' ', '', $_POST['fax']);
    $email=$_POST['email'];

    if (strlen($telp) > 8 && strlen($fax) > 8) {
      if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])){
          $editId = $_POST['edit_id'];
          $queryUpdate = "update customer set nama_customer='$nama', alamat='$alamat',telp='$telp',fax='$fax',email='$email' where id_customer='$editId'";
          $update=mysqli_query($conn,$queryUpdate);
          header('location: dashboard.php?menu=customer');
          
      }else{
        $query_last_id = "SELECT MAX(id_customer) AS last_id FROM customer";
        $result_last_id = mysqli_query($conn, $query_last_id);
        $row = mysqli_fetch_assoc($result_last_id);
        $last_id = $row['last_id'];
  
        if ($last_id) {
            $numeric_part = substr($last_id, 3);
            $increment = (int)$numeric_part + 1;
  
            $formatted_number = str_pad($increment, 4, '0', STR_PAD_LEFT);
  
            $new_id = 'CU-' . $formatted_number;
        } else {
            $new_id = 'CU-0001';
        }
  
        $idCustomer = $new_id;
        $querySubmit = "insert into customer(id_customer,nama_customer,alamat, telp, fax,email) values ('$idCustomer','$nama','$alamat','$telp','$fax','$email')";
        $insert=mysqli_query($conn,$querySubmit);
        header("location: dashboard.php?menu=customer&str=$panjang");
      }
    }else{
      header('location: dashboard.php?menu=customer&msg=Panjang Nomor atau fax minimal 9');
    }

}else if(isset($_POST['submit']) && (empty($_POST['nama_customer']) || empty($_POST['alamat']) || empty($_POST['telp']) || empty($_POST['fax'])|| empty($_POST['email']))){
  header('location: dashboard.php?menu=customer&msg=data tidak lengkap');
}

if(isset($_GET['edit_id']) && !empty($_GET['edit_id'])){
    $editId = $_GET['edit_id'];
    $queryEdit="select * from customer where id_customer='$editId'";

    $editRes=mysqli_query($conn,$queryEdit);
    $editData=mysqli_fetch_assoc($editRes);
}

if(isset($_GET['delete_id']) && !empty($_GET['delete_id'])){
  $deleteId = $_GET['delete_id'];
  $queryDelete = "delete from customer where id_customer = '$deleteId'";
  $deleteRes = mysqli_query($conn,$queryDelete);
  header('location: dashboard.php?menu=customer');
}
?>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-data" action="dashboard.php?menu=customer" method="POST">
          <div class="mb-3">
            <label for="nama_customer" class="form-label">Nama Customer</label>
            <input type="text" class="form-control" name="nama_customer" value="<?= isset($editData['nama_customer']) ? $editData['nama_customer'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= isset($editData['alamat']) ? $editData['alamat'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="telp" class="form-label">Telepon</label>
            <input type="number" min="8" name="telp" class="form-control" value="<?= isset($editData['telp']) ? $editData['telp'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="fax" class="form-label">Fax</label>
            <input type="number" min="8" name="fax" class="form-control" value="<?= isset($editData['fax']) ? $editData['fax'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= isset($editData['email']) ? $editData['email'] : '' ?>">
          </div>

          <input type="hidden" name="edit_id" class="form-control" value="<?= isset($editData['id_customer']) ? $editData['id_customer'] : '' ?>">
          <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php if(isset($_GET['msg'])) {?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <!-- Pesan error dari GET request -->
    <?= $_GET['msg'] ?>
    
    <!-- Tombol untuk menutup notifikasi -->
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php }?>

<table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Customer</th>
      <th scope="col">Alamat</th>
      <th scope="col">Telepon</th>
      <th scope="col">Fax</th>
      <th scope="col">Email</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($dataCust = mysqli_fetch_assoc($allData)){ ?>
        <tr>
            <th><?= $i++ ?></th>
            <td><?= $dataCust['nama_customer'] ?></td>
            <td><?= $dataCust['alamat'] ?></td>
            <td><?= $dataCust['telp'] ?></td>
            <td><?= $dataCust['fax'] ?></td>
            <td><?= $dataCust['email'] ?></td>
            <td>
                <a href="dashboard.php?menu=customer&edit_id=<?= $dataCust['id_customer'] ?>" class="btn btn-primary">Edit</a>
                <a href="dashboard.php?menu=customer&delete_id=<?= $dataCust['id_customer'] ?>" onclick="return confirm('Yakin Hapus Data?')" class="btn btn-danger">Hapus</a>
            </td>
        </tr>
    <?php } ?>
  </tbody>
</table>