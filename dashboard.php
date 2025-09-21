<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="d-flex" style="min-height:100vh;width:100vw;">
    <?php 
        session_start();
        $userLvl=$_SESSION['level'] ?? '';
    ?>
    <nav class="navbar navbar-expand-lg bg-body-tertiary align-items-start p-4">
        <div class="container-fluid flex-column">
            <p class="navbar-brand"><?= $_SESSION['username'] ?></p>
            <p class="navbar-brand"><?= $userLvl === 'petugas' ? 'Petugas' : 'Manager' ?></p>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav flex-column">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php?menu=customer">Customer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php?menu=item">Item</a>
                </li>

               <?php 
                    if($userLvl === 'petugas'){?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php?menu=petugas">Petugas</a>
                        </li>
                <?php }else{ ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php?menu=manager">Manager</a>
                    </li>
                <?php } ?>

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php?menu=transaction">Transaksi</a>
                </li>

                <li class="nav-item">
                    <form action="logout.php" method="POST">
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    <div class="w-100">
        <div class="bg-secondary p-3">
            Dashboard
        </div>
        <div class="p-3">
            <?php 
                $menu=$_GET['menu'] ?? '';

                if($menu !== ''){?>
                    <button id="btn-create" type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        Create
                    </button>
            <?php
                } 
            ?>
        </div>
        <div class="p-3">
            <?php
                $menu=$_GET['menu'] ?? '';
    
                switch($menu){
                    case 'customer':
                        include('./menu/customer.php');
                        break;
                    case 'item':
                        include('./menu/item.php');
                        break;
                    case 'petugas':
                        include('./menu/petugas.php');
                        break;
                    case 'manager':
                        include('./menu/manager.php');
                        break;
                    case 'transaction':
                        include('./menu/transaction.php');
                        break;
                    default:
                        echo'<h1 class="text-center">Welcome To Dashboard</h1>';
                        break;
                }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>

<script>
    document.addEventListener('DOMContentLoaded', function(){

        document.getElementById('btn-create').addEventListener('click', function(){
            const form = document.getElementById('form-data')
            form.querySelectorAll('input').forEach(input=>{
                input.value=''
                console.log('input create')
            })
            form.querySelectorAll('select').forEach(input=>{
                input.selectedIndex=0
            })
            form.querySelector('#item-list').querySelectorAll('option').forEach(opt=>{
                if(opt.dataset.stock != 0){
                    opt.classList.remove('d-none')
                }
            })
            if(form.querySelector('#item-container')){
                form.querySelector('#item-container').innerHTML=''
            }
        })

        const modal = document.getElementById('staticBackdrop')
        const url = new URLSearchParams(window.location.search)

        if(url.has('edit_id')){
            let editModal = new bootstrap.Modal(modal)
            editModal.show();
        }

        modal.addEventListener('hidden.bs.modal', function(){
            const url = new URL(window.location.href)
            url.searchParams.delete('edit_id')
            window.history.replaceState({}, document.title, url.pathname+'?'+url.searchParams.toString())

             modal.querySelector('form').reset(); 
        })

    })
</script>