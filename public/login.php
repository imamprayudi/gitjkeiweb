<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="assets/js/login.js"></script>
</head>
<body>
  <div id="outer">
  <div class="kepala">
    <img border="0" src="assets/images/jvclogo.png" alt="JVCKENWOOD" width="419" height="120" />
  </div>
  <div class="cssmenu">
    <ul>
      <li class='active '><a href='index.php'><span>Home</span></a></li>
      <li><a href='login.php'><span>Login</span></a></li>
    </ul>
  </div>
</div>  <!-- div=outer -->
<div id="divInput">
	<form id="frmdata" action="validasi.php" method="post">
		<label for="userid">USER ID : </label>
		<input type="text" id="userid" name="userid" placeholder="input your user id" size="20">
		<span id="erruser" class="err"></span><br><br>
		<label for="kunci">PASSWORD : </label>
		<input type="password" id="kunci" name="kunci" size="20">&nbsp;&nbsp;
		<span id="errkunci" class="err"></span><br>
		<button id="btnSubmit" type="submit" class="btn btn-success">LOGIN</button>&nbsp;&nbsp;
		<span id="status" class="err"></span>
	</form>
</div>

</body>
</html>