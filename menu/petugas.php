<?php
include('connection.php');

$queryAll = 'select * from petugas';
$allData = mysqli_query($conn, $queryAll);

if(isset($_POST['submit']) && !empty($_POST['nama_user']) && !empty($_POST['username']) && !empty($_POST['password'])){
    $nama=$_POST['nama_user'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    $level=$_SESSION['id_level'];

    if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])){
        $editId = $_POST['edit_id'];
        $queryUpdate = "update petugas set nama_user='$nama',username='$username', password='$password',level='$level' where id_user='$editId'";
        $update=mysqli_query($conn,$queryUpdate);
        header('location: dashboard.php?menu=petugas');
        
    }else{
      $querySubmit = "insert into petugas(nama_user,username, password, level) values ('$nama','$username','$password','$level')";
      $insert=mysqli_query($conn,$querySubmit);
      header('location: dashboard.php?menu=petugas');
    }
}else if(isset($_POST['submit']) && (empty($_POST['nama_user']) || empty($_POST['username']) || empty($_POST['password']))){
  header('location: dashboard.php?menu=petugas&msg=data tidak lengkap');
}

if(isset($_GET['edit_id']) && !empty($_GET['edit_id'])){
    $editId = $_GET['edit_id'];
    $queryEdit="select * from petugas where id_user='$editId'";

    $editRes=mysqli_query($conn,$queryEdit);
    $editData=mysqli_fetch_assoc($editRes);
}

if(isset($_GET['delete_id']) && !empty($_GET['delete_id'])){
  $deleteId = $_GET['delete_id'];
  $queryDelete = "delete from petugas where id_user = '$deleteId'";
  $deleteRes = mysqli_query($conn,$queryDelete);
  header('location: dashboard.php?menu=petugas');
}
?>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">petugas</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-data" action="dashboard.php?menu=petugas" method="POST">
          <div class="mb-3">
            <label for="nama_user" class="form-label">Nama Petugas</label>
            <input type="text" class="form-control" name="nama_user" value="<?= isset($editData['nama_user']) ? $editData['nama_user'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= isset($editData['username']) ? $editData['username'] : '' ?>">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="text" name="password" class="form-control" value="<?= isset($editData['password']) ? $editData['password'] : '' ?>">
          </div>

          <input type="hidden" name="edit_id" class="form-control" value="<?= isset($editData['id_user']) ? $editData['id_user'] : '' ?>">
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
      <th scope="col">Nama Petugas</th>
      <th scope="col">Username</th>
      <th scope="col">Password</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($dataCust = mysqli_fetch_assoc($allData)){ ?>
        <tr>
            <th><?= $i++ ?></th>
            <td><?= $dataCust['nama_user'] ?></td>
            <td><?= $dataCust['username'] ?></td>
            <td><?= $dataCust['password'] ?></td>
            <td>
                <a href="dashboard.php?menu=petugas&edit_id=<?= $dataCust['id_user'] ?>" class="btn btn-primary">Edit</a>
                <a href="dashboard.php?menu=petugas&delete_id=<?= $dataCust['id_user'] ?>" onclick="return confirm('Yakin Hapus Data?')" class="btn btn-danger">Hapus</a>
            </td>
        </tr>
    <?php } ?>
  </tbody>
</table>