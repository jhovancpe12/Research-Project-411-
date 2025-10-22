<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;   
}
include "db.php";
$borrowers=[];
$items=[];
$transactions=[];
$query = "SELECT * FROM borrowers";
$exe = mysqli_query($Con,$query);
//borrowers
if(!$exe){
    echo "error1";
}
else{
    if(mysqli_num_rows($exe)> 0){
        while($row= mysqli_fetch_assoc($exe)){
            array_push($borrowers, $row);
        }     
    }
}
$query = "SELECT * FROM items";
$exe = mysqli_query($Con,$query);
//items
if(!$exe){
    echo "error1";
}
else{
    if(mysqli_num_rows($exe)> 0){
        while($row= mysqli_fetch_assoc($exe)){
            array_push($items, $row);
        }     
    }
}
$query = "SELECT * FROM transaction";
$exe = mysqli_query($Con,$query);
//transaction
if(!$exe){
    echo "error1";
}
else{
    if(mysqli_num_rows($exe)> 0){
        while($row= mysqli_fetch_assoc($exe)){
            array_push($transactions, $row);
        }     
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="bootstrap/bootstrap1/css/bootstrap.css" rel = "stylesheet">
  <script src ="JS/jquery-3.7.1.min.js"></script>
  <title>Document</title>
  <style>
    .nav-tabs{
      padding:5px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
 <ul class="nav nav-tabs">
  <div class="d-flex w-100">
    <div class="me-auto d-flex">
      <li class="nav-item">
        <a class="nav-link active" data-tab="scan" href="#">Scan</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-tab="borrowers" href="#">BORROWERS</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-tab="items" href="#">ITEMS</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-tab="transaction" href="#">TRANSACTION</a>
      </li>
    </div>
    <li class="nav-item">
      <a class="nav-link" href="logout.php">LOGOUT</a>
    </li>
  </div>
</ul>

  <div id="scan" class="tab-content">
  <h4>Scan Data</h4>
  <p>This is the Scan container content.</p>
  <!-- Butangan code for scan -->
</div>
<div id="borrowers" class="tab-content" style="display:none;">
    <table class = "table table-bordered">
  <thead>
    <tr class="table-primary">
      <th scope="col">BorrowerID</th>
      <th scope="col">School ID</th>
      <th scope="col">Firstname</th>
      <th scope="col">Lastname</th>
      <th scope="col">Email Address</th>
      <th scope="col">Phone#</th>
      <th scope="col">Borrow Date</th>
      <th scope="col">Return Date</th>
    </tr>
  </thead>
  <tbody>
     <?php foreach($borrowers as $borrower): extract($borrower);?>
                <tr>
                    <td><?php echo $borrowerID?></td>
                    <td><?php echo $school_id?></td>
                    <td><?php echo $firstname?></td>
                    <td><?php echo $lastname?></td>
                    <td><?php echo $email?></td>
                    <td><?php echo $phone_number?></td>
                    <td><?php echo $borrow_date?></td>
                    <td><?php echo $return_date?></td>
                </tr>
                <?php endforeach;?>
  </tbody>
</table>
</div>

<div id="items" class="tab-content" style="display:none;">
  <!-- Butangan code for Items -->
     <table class = "table table-bordered">
  <thead>
    <tr class="table-primary">
      <th scope="col">Items ID</th>
      <th scope="col">Barcode</th>
      <th scope="col">Item name</th>
      <th scope="col">Quantity</th>
    </tr>
  </thead>
  <tbody>
    
     <?php foreach($items as $item): extract($item);?>
                <tr>
                    <td><?php echo $itemsID?></td>
                    <td><?php echo $barcode?></td>
                    <td><?php echo $item_name?></td>
                    <td><?php echo $quantity?></td>
                </tr>
                <?php endforeach;?>
  </tbody>
</table>
</div>

<div id="transaction" class="tab-content" style="display:none;">
  <h4>Transaction Data</h4>
  <p>This is the Transaction container content.</p>
     <table class = "table table-bordered">
  <thead>
    <tr class="table-primary">
      <th scope="col">Transaction ID</th>
      <th scope="col">Items ID</th>
      <th scope="col">Borrower ID</th>
      <th scope="col">Borrow Date</th>
      <th scope="col">Return Date</th>
    </tr>
  </thead>
  <tbody>
    
     <?php foreach($transactions as $transaction): extract($transaction);?>
                <tr>
                    <td><?php echo $transactionID?></td>
                    <td><?php echo $itemsID?></td>
                    <td><?php echo $borrowerID?></td>
                    <td><?php echo $borrow_date?></td>
                     <td><?php echo $return_date?></td>
                </tr>
                <?php endforeach;?>
  </tbody>
</table>
  <!-- Butangan code for Transaction -->
</div>

<script>
  const tabs = document.querySelectorAll('.nav-link[data-tab]');
  const contents = document.querySelectorAll('.tab-content');

  tabs.forEach(tab => {
    tab.addEventListener('click', (e) => {
      e.preventDefault();

      // Remove active class from all tabs
      tabs.forEach(t => t.classList.remove('active'));

      // Hide all containers
      contents.forEach(c => c.style.display = 'none');

      // Activate current tab and show container
      tab.classList.add('active');
      const tabId = tab.getAttribute('data-tab');
      document.getElementById(tabId).style.display = 'block';
    });
  });
</script>

  <!-- <body style="text-align:center; font-family: Arial; margin-top: 100px;">
  <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
  <a href="logout.php">Logout</a> -->
</body>
</html>

