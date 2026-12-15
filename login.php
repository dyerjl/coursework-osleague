<?php
  include 'navbar.php';
?>

<!DOCTYPE HTML>
<head>
  <!-- Latest compiled and minified CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Latest compiled JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="stylesheet.css">
</head>

<!-------------------------------------------------------------------------------------------------------------------------------------->


<html>

<!-- Log-in form -->
<body>
  
  <div class="min-vh-100 d-flex justify-content-center align-items-center bg-light">
    <form action="processlogin.php" method = "post">
      Email: <input type="text" name ="email"><br>
      Password: <input type="password" name ="password"><br>
        
      <input type="submit" value="Submit"><br>
    </form>
  </div>

</body>

</html> 


    

<!-- Creating navbar 
<div class="jumbotron text-center" id="main-jumbotron">
  <div class="row">
    <div class="col-sm-4" id="jumbo-left-column"></div>
    <div class="col-sm-4" id="jumbo-mid-column"></div>
    <div class="col-sm-4"></div>
  </div>
</div>
-->
