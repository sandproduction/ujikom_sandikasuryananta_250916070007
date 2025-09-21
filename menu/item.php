<?php
include('connection.php');

$queryAll = 'select * from item';
$allData = mysqli_query($conn, $queryAll);

if(isset($_POST['submit']) && !empty($_POST['nama_item']) && !empty($_POST['uom']) && !empty($_POST['harga_beli']) && !empty($_POST['harga_jual'])){
    $nama=$_POST['nama_item'];
    $uom=$_POST['uom'];
    $harga_beli=$_POST['harga_beli'];
    $harga_jual=$_POST['harga_jual'];

    if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])){
        $editId = $_POST['edit_id'];
        $queryUpdate = "update item set nama_item='$nama', uom='$uom',harga_beli='$harga_beli',harga_jual='$harga_jual' where id_item='$editId'";
        $update=mysqli_query($conn,$queryUpdate);
        header('location: dashboard.php?menu=item');
        
    }else{
      $query_last_id = "SELECT MAX(id_item) AS last_id FROM item";
      $result_last_id = mysqli_query($conn, $query_last_id);
      $row = mysqli_fetch_assoc($result_last_id);
      $last_id = $row['last_id'];

      if ($last_id) {
          $numeric_part = substr($last_id, 3);
          $increment = (int)$numeric_part + 1;

          $formatted_number = str_pad($increment, 4, '0', STR_PAD_LEFT);

          $new_id = 'ITM' . $formatted_number;
      } else {
          $new_id = 'ITM0001';
      }

      $iditem = $new_id;
      $querySubmit = "insert into item(id_item,nama_item,uom, harga_beli, harga_jual) values ('$iditem','$nama','$uom','$harga_beli','$harga_jual')";
      $insert=mysqli_query($conn,$querySubmit);
      header('location: dashboard.php?menu=item');
    }
}else if(isset($_POST['submit']) && (empty($_POST['nama_item']) || empty($_POST['uom']) || empty($_POST['harga_beli']) || empty($_POST['harga_jual']))){
  header('location: dashboard.php?menu=item&msg=data tidak lengkap');
}

if(isset($_GET['edit_id']) && !empty($_GET['edit_id'])){
    $editId = $_GET['edit_id'];
    $queryEdit="select * from item where id_item='$editId'";

    $editRes=mysqli_query($conn,$queryEdit);
    $editData=mysqli_fetch_assoc($editRes);
}

if(isset($_GET['delete_id']) && !empty($_GET['delete_id'])){
  $deleteId = $_GET['delete_id'];
  $queryDelete = "delete from item where id_item = '$deleteId'";
  $deleteRes = mysqli_query($conn,$queryDelete);
  header('location: dashboard.php?menu=item');
}
?>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">ITEM</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-data" action="dashboard.php?menu=item" method="POST">
          <div class="mb-3">
            <label for="nama_item" class="form-label">Nama Item</label>
            <input type="text" class="form-control" name="nama_item" value="<?= isset($editData['nama_item']) ? $editData['nama_item'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="uom" class="form-label">uom</label>
            <input type="text" name="uom" class="form-control" value="<?= isset($editData['uom']) ? $editData['uom'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="harga_beli" class="form-label">Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="<?= isset($editData['harga_beli']) ? $editData['harga_beli'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="harga_jual" class="form-label">Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control" value="<?= isset($editData['harga_jual']) ? $editData['harga_jual'] : '' ?>">
          </div>

          <input type="hidden" name="edit_id" class="form-control" value="<?= isset($editData['id_item']) ? $editData['id_item'] : '' ?>">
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
      <th scope="col">Nama item</th>
      <th scope="col">UOM</th>
      <th scope="col">Harga Beli</th>
      <th scope="col">Harga Jual</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($dataCust = mysqli_fetch_assoc($allData)){ ?>
        <tr>
            <th><?= $i++ ?></th>
            <td><?= $dataCust['nama_item'] ?></td>
            <td><?= $dataCust['uom'] ?></td>
            <td><?= $dataCust['harga_beli'] ?></td>
            <td><?= $dataCust['harga_jual'] ?></td>
            <td>
                <a href="dashboard.php?menu=item&edit_id=<?= $dataCust['id_item'] ?>" class="btn btn-primary">Edit</a>
                <a href="dashboard.php?menu=item&delete_id=<?= $dataCust['id_item'] ?>" onclick="return confirm('Yakin Hapus Data?')" class="btn btn-danger">Hapus</a>
            </td>
        </tr>
    <?php } ?>
  </tbody>
</table>