<?php
include('connection.php');

$queryAll = 'select s.*, c.nama_customer from sales s
              join customer c on s.id_customer = c.id_customer';
$allData = mysqli_query($conn, $queryAll);

$queryCustomer = 'select * from customer';
$customerData = mysqli_query($conn, $queryCustomer);

$queryItem = 'select * from item';
$itemData = mysqli_query($conn, $queryItem);


function generateDoNumber($conn) {
    $today = date("Ymd");
    $prefix = "DO-" . $today . "-";
    $query = "SELECT do_number FROM sales WHERE do_number LIKE '$prefix%' ORDER BY do_number DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastDoNumber = $row['do_number'];

        $lastNumber = (int)substr($lastDoNumber, -3);
        $newNumber = $lastNumber + 1;

        $newDoNumber = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    } else {
        $newDoNumber = $prefix . "001";
    }

    return $newDoNumber;
}

if(isset($_POST['submit']) && !empty($_POST['id_customer']) && !empty($_POST['id_item']) && !empty($_POST['tgl_sales'])){
    $customer=$_POST['id_customer'];
    $item=$_POST['id_item'];
    $tgl_sales=$_POST['tgl_sales'];
    $status='Belum Lunas';

    $qtys=$_POST['qty'];
    $amounts=$_POST['amount'];
    $prices=$_POST['price'];

    if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])){
      $editId = $_POST['edit_id'];
      //===================== UPDATE SALES =========================
      $querySubmit = "update sales set tgl_sales='$tgl_sales', id_customer='$customer' where id_sales='$editId'";
      $updateSales=mysqli_query($conn,$querySubmit);

      //===================== UPDATE TRANSACTION =========================
      if($updateSales){
        foreach($item as $index => $id_item){
          $qty = (int)$qtys[$index];
          $amount = (int)$amounts[$index];
          $price = (int)$prices[$index];

          $checkItem = "select id_item from transaction where id_sales = '$editId' and id_item = '$id_item'";
          $checkItemRes = mysqli_query($conn,$checkItem);

          if(mysqli_num_rows($checkItemRes) > 0){
            if($qty == 0){
              $queryUpdateTransaction = "delete from transaction where id_item=$id_item and id_sales=$editId";
            }else{
              $queryUpdateTransaction = "update transaction set quantity=$qty, amount=$amount where id_item='$id_item' and id_sales='$editId'";
            }
            mysqli_query($conn,$queryUpdateTransaction);

          }else{
            $query_last_id = "SELECT MAX(id_transaction) AS last_id FROM transaction";
            $result_last_id = mysqli_query($conn, $query_last_id);
            $row = mysqli_fetch_assoc($result_last_id);
            $last_id = $row['last_id'];
      
            if ($last_id) {
                $numeric_part = substr($last_id, 3);
                $increment = (int)$numeric_part + 1;
      
                $formatted_number = str_pad($increment, 4, '0', STR_PAD_LEFT);
      
                $new_id = 'TRS' . $formatted_number;
            } else {
                $new_id = 'TRS0001';
            }
      
            $idTransaction = $new_id;
      
            if($qty != 0){
              $querySubmit = "insert into transaction(id_transaction,id_item, quantity, price, amount, id_sales) 
                              values ('$idTransaction','$id_item','$qty','$price','$amount','$editId')";
              $insert=mysqli_query($conn,$querySubmit);
            }
          }
        }
  
        header('location: dashboard.php?menu=transaction');
        exit;
      }
        
    }else{
      //===================== INSERT SALES =========================
      $query_last_id = "SELECT MAX(id_sales) AS last_id FROM sales";
      $result_last_id = mysqli_query($conn, $query_last_id);
      $row = mysqli_fetch_assoc($result_last_id);
      $last_id = $row['last_id'];

      if ($last_id) {
          $numeric_part = substr($last_id, 3);
          $increment = (int)$numeric_part + 1;

          $formatted_number = str_pad($increment, 4, '0', STR_PAD_LEFT);

          $new_id = 'INV' . $formatted_number;
      } else {
          $new_id = 'INV0001';
      }

      $idSales = $new_id;
      $doNumberBaru = generateDoNumber($conn);

      $querySubmit = "insert into sales(id_sales,tgl_sales, id_customer, do_number, status) values ('$idSales','$tgl_sales','$customer','$doNumberBaru', '$status')";
      $insertSales=mysqli_query($conn,$querySubmit);

      //===================== INSERT TRANSACTION =========================
      if($insertSales){

        foreach($item as $index => $data){

          $qty = (int)$qtys[$index];
          $amount = (int)$amounts[$index];
          $price = (int)$prices[$index];

          $query_last_id = "SELECT MAX(id_transaction) AS last_id FROM transaction";
          $result_last_id = mysqli_query($conn, $query_last_id);
          $row = mysqli_fetch_assoc($result_last_id);
          $last_id = $row['last_id'];
    
          if ($last_id) {
              $numeric_part = substr($last_id, 3);
              $increment = (int)$numeric_part + 1;
    
              $formatted_number = str_pad($increment, 4, '0', STR_PAD_LEFT);
    
              $new_id = 'TRS' . $formatted_number;
          } else {
              $new_id = 'TRS0001';
          }
    
          $idTransaction = $new_id;
    
          if($qty != 0){
            $querySubmit = "insert into transaction(id_transaction,id_item, quantity, price, amount, id_sales) 
                            values ('$idTransaction','$data','$qty','$price','$amount','$idSales')";
            $insert=mysqli_query($conn,$querySubmit);
          }
        }
  
        header('location: dashboard.php?menu=transaction');
        exit;
      }
    }
}else if(isset($_POST['submit']) && (empty($_POST['id_customer']) || empty($_POST['id_item']) || empty($_POST['tgl_sales']))){
  header('location: dashboard.php?menu=transaction&msg=data tidak lengkap');
}

if(isset($_GET['edit_id']) && !empty($_GET['edit_id'])){
    $editId = $_GET['edit_id'];
    $queryEdit="select * from sales where id_sales='$editId'";

    $editRes=mysqli_query($conn,$queryEdit);
    $editData=mysqli_fetch_assoc($editRes);

    //================ AMBIL DATA ITEM ==================
    $queryDataItem = "select t.*, i.* from transaction t 
                      join item i on i.id_item=t.id_item 
                      where t.id_sales = '$editId'";

    $dataItemRes = mysqli_query($conn,$queryDataItem);
    $dataItemListing=[];

    while($row=mysqli_fetch_assoc($dataItemRes)){
      $dataItemListing[]=$row;
    }

}

if(isset($_GET['delete_id']) && !empty($_GET['delete_id'])){
  $deleteId = $_GET['delete_id'];
  $queryDeleteTransaction = "delete from transaction where id_sales = '$deleteId'";
  mysqli_query($conn,$queryDeleteTransaction);

  $queryDeleteSales = "delete from sales where id_sales = '$deleteId'";
  mysqli_query($conn,$queryDeleteSales);
  header('location: dashboard.php?menu=transaction');
}
?>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Transaksi</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-data" action="dashboard.php?menu=transaction" method="POST">

          <div class="mb-3">
            <label for="tgl_sales" class="form-label">Tanggal</label>
            <input type="date" name="tgl_sales" class="form-control" value="<?= isset($editData['tgl_sales']) ? $editData['tgl_sales'] : '' ?>">
          </div>

          <!-- ------- PILIH CUSTOMER --------- -->
          <div class="mb-3">
            <label for="nama_user" class="form-label">Customer</label>
            <select name="id_customer" class="form-control">
              <option value="">-- Pilih Customer --</option>
              <?php while($dataCustomer = mysqli_fetch_assoc($customerData)){?>
                <option value="<?= $dataCustomer['id_customer'] ?>" <?= isset($editData['id_customer']) && $editData['id_customer'] == $dataCustomer['id_customer'] ? 'selected' : '' ?>><?= $dataCustomer['nama_customer']?></option>
              <?php } ?>
            </select>
          </div>

          <!-- ------- PILIH ITEM --------- -->
          <div class="mb-3">
            <label for="item" class="form-label">Item</label>
            <select name="id_item" class="form-control" id="item-list">
              <option value="">-- Pilih Item --</option>

              <?php
                $existingIds = !empty($dataItemListing) ? array_column($dataItemListing, 'id_item') : [];

                while($dataItem = mysqli_fetch_assoc($itemData)){?>

                <option value="<?= $dataItem['id_item'] ?>" 
                        data-price="<?= $dataItem['harga_jual'] ?>"
                        class="<?= !empty($existingIds) && in_array($dataItem['id_item'], $existingIds) ? 'd-none' : '' ?>">
                
                  <?= $dataItem['nama_item']?>
                </option>

              <?php } ?>
            
            </select>
          </div>
          <div id="item-container" class="w-100 mb-3">
                  <?php 
                    if(isset($dataItemListing) && !empty($dataItemListing)){
                      foreach($dataItemListing as $data){
                  ?>
                    <div class="item-row mb-2 d-flex gap-2">
                          <div>
                            <label for="">Item</label>
                            <input type="hidden" class="id-item" name="id_item[]" value="<?= $data['id_item'] ?>" readonly>
                            <input class="form-control" value="<?= $data['nama_item'] ?>" readonly>
                          </div>
                          <div>
                            <label>Harga</label>
                            <input class="form-control price" name="price[]" value="<?= $data['harga_jual'] ?>" readonly>
                          </div>
                          <div>
                            <label>Quantity</label>
                            <input class="form-control qty" type="number" name="qty[]" value="<?= $data['quantity'] ?>" min="0">
                          </div>
                          <div>
                            <label>Amount</label>
                            <input class="form-control amount" name="amount[]" min="0" value="<?= $data['amount'] ?>" readonly>
                          </div>
                    </div>

                <?php }
                } ?>
          </div>

          <input type="hidden" name="edit_id" class="form-control" value="<?= isset($editData['id_sales']) ? $editData['id_sales'] : '' ?>">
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

<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Sales No</th>
      <th scope="col">DO No</th>
      <th scope="col">Tanngal Sales</th>
      <th scope="col">Customer</th>
      <th scope="col">Status</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($dataCust = mysqli_fetch_assoc($allData)){ ?>
        <tr>
            <th><?= $i++ ?></th>
            <td><?= $dataCust['id_sales'] ?></td>
            <td><?= $dataCust['do_number'] ?></td>
            <td><?= $dataCust['tgl_sales'] ?></td>
            <td><?= $dataCust['nama_customer'] ?></td>
            <td>
              <form action="update_status.php" method="POST">
                <input type="hidden" name="id_sales" value="<?= $dataCust['id_sales'] ?>">
                
                <select name="status" onchange="this.form.submit()" class="form-control">
                    <option value="Belum Lunas" <?= $dataCust['status'] === 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                    <option value="Lunas" <?= $dataCust['status'] === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                </select>
              </form>
            </td>
            
            <td>
                <a href="dashboard.php?menu=transaction&edit_id=<?= $dataCust['id_sales'] ?>" class="btn btn-primary">Edit</a>
                <a href="dashboard.php?menu=transaction&delete_id=<?= $dataCust['id_sales'] ?>" onclick="return confirm('Yakin Hapus Data?')" class="btn btn-danger">Hapus</a>
            </td>
        </tr>
    <?php } ?>
  </tbody>
</table>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    document.addEventListener('input', function(e){
      if(e.target.classList.contains('qty')){
        console.log('qty change')
        calculateTotal()
      }
    })
  })

  function calculateTotal(){
    console.log('total')
    let grandTotal =0
    document.querySelectorAll('.item-row').forEach(row=>{
      const qty = row.querySelector('.qty')
      const price = row.querySelector('.price')

      grandTotal += parseInt(qty.value) * parseInt(price.value)
      row.querySelector('.amount').value = parseInt(qty.value) * parseInt(price.value)
    })
  }

  document.getElementById('item-list').addEventListener('change', function(e){
    console.log('add list')
    const select = e.target
    const option = select.options[select.selectedIndex]

    if(!option.value) return

    const itemContainer = document.getElementById('item-container')

    const row = document.createElement('div')
    row.classList.add('mb-2', 'item-row', 'd-flex', 'gap-2')
    row.innerHTML=`
      <div>
        <label>Item</label>
        <input type="hidden" name="id_item[]" value="${option.value}">
        <input class="form-control" value="${option.textContent.trim()}" readonly>
      </div>
      <div>
        <label>Harga</label>
        <input class="form-control price" name="price[]" value="${option.dataset.price}" readonly>
      </div>
      <div>
        <label>Quantity</label>
        <input class="form-control qty" type="number" name="qty[]" value="1" min="0">
      </div>
      <div>
        <label>Amount</label>
        <input class="form-control amount" name="amount[]" min="0" readonly>
      </div>
    `

    itemContainer.appendChild(row)

    option.classList.add('d-none')
    select.selectedIndex =0
    calculateTotal()

  })
</script>