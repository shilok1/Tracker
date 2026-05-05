<?php

  session_start();

  if (!isset($_SESSION['numbers'])) {
    $_SESSION['numbers']= array();
  }

  $result = "";

  if (isset($_POST['add'])) {
    $number = $_POST['number'];

     if ($number !== "") {
    $_SESSION['numbers'][] = $number;
     }
  }

  if (isset($_POST['search'])) {
    $search = $_POST['searchNumber'];
    $positions = array();

    foreach ($_SESSION['numbers'] as $index => $num) {
      if ($num == $search) {
        $positions[] = $index + 1;
      }
    }

    if (count($positions) > 0) {
      $result = "Numbers found at position: " . implode(",", $positions);
    }
    else{
      $result = "Number not found";
    }
  }

  if (isset($_POST['clear'])) {
    $_SESSION['numbers'] = array();
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tracker</title>
  <style>
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background-color: #f1f8e9; /* Light, soft green background */
      color: #222222;
      text-align: center;
      margin-top: 50px;
    }

    .box {
      width: 400px;
      margin: auto;
      background-color: #e0faff;
      padding: 25px;
      border: 3px solid #66bb6a;
      border-radius: 12px;
      box-shadow: 6px 6px 0px #ab47bc;
    }

    input {
      padding: 8px;
      width: 60%;
      margin: 5px;
      border: 2px solid #66bb6a;
      border-radius: 5px;
      font-family: inherit;
    }

    button {
      padding: 8px 15px;
      margin: 5px;
      background-color: #81c784;
      color: white;
      border: 2px solid #4caf50;
      border-radius: 5px;
      cursor: pointer;
      font-family: inherit;
      font-weight: bold;
    }

    button:hover {
      background-color: #ce93d8;
      border-color: #ab47bc;
    }

    .numbers {
      margin-top: 20px;
      background-color: #ffffff;
      padding: 10px;
      border: 2px dashed #ab47bc;
      border-radius: 8px;
      word-break: break-all; /* Prevents large numbers from overflowing */
      overflow-wrap: break-word;
    }

    .result {
      margin-top: 15px;
      font-weight: bold;
      color: #8e24aa;
      font-size: 18px;
    }
  </style>
</head>
<body>
  
<div class="box">
  <h2>Number Tracker</h2>

  <form action="" method="post">
    <input type="number" name="number" placeholder="Enter number" id="">
    <button type="submit" name="add">Add</button>
  </form>

  <form action="" method="post">
    <input type="number" name="searchNumber" placeholder="Search number" id="">
    <button type="submit" name="search">Search</button>
  </form>

  <form action="" method="post">
    <button type="submit" name="clear">Clear all</button>
  </form>

  <div class="numbers">

  <h3>Stored Numbers</h3>

  <?php

  if (count($_SESSION['numbers']) > 0) {
    foreach ($_SESSION['numbers'] as $num ) {
      echo $num . "<br>";
    }
  }
  else {
    echo "No numbers added";
  }
  ?>
  </div>



 <div class="result">
  <?php echo $result; ?>
 </div>

</div>


</body>
</html>