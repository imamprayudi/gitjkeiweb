<?php
/*
  Project    : Jeinweb Backup on Cloud
  Modul      : Reply login
  Programmer : Imam Prayudi
  Update     : 11 Desember 2019

*/

session_start();
require_once '../config/koneksi.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['userid'] ?? '');
    $password = trim($_POST['kunci'] ?? '');
    // echo 'nama : ' . $username . '<br>';
    // echo 'pass : ' . $password . '<br>';
  //    echo json_encode(['username' => $username, 'password' => $password]);


// Ambil data dari POST
$username = $_POST['userid'] ?? '';
$password = $_POST['kunci'] ?? '';

// Query dengan prepared statement
$sql = "SELECT * FROM usertbl WHERE userid = :userid and userpass = :password LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  'userid' => $username,
  'password' => $password
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
  $_SESSION['userid'] = $user['userid'];
  // $_SESSION['userid'] = 'yudi'; // contoh field
  $_SESSION['usersecure']   = $user['usersecure']; // contoh field lain
  $_SESSION['login']  = true;
    echo 'success';
} else {
    echo "Access Denied - Invalid username or password.";
}






}  // end post


// if($_POST)
// {
//   $puserid = $_POST['userid'];
//   $ppassword = $_POST['password'];
//   $rs = $db->Execute("select * from usertbl where UserId = '" . $puserid . "'" . " and UserPass = '" . $ppassword . "'");
//   $sukses = $rs->RecordCount();
//   if($sukses > 0)
//   {
//     $_SESSION['usr'] = $rs->fields[0];
//     $_SESSION['usrsecure'] = $rs->fields[2];
//     $_SESSION['usrgroup'] = $rs->fields[3];
//     $_SESSION['usrname'] = $rs->fields[4];
//     $_SESSION['usrmail'] = $rs->fields[5];
//     $data['success'] = true;
//     $data['message'] = "LOGIN SUCCESSFULL";
    
//     /*  input data to log  */
//     $insuser = $rs->fields[0];
//     $qryins = "insert into log1(userid,waktu) values('" . $insuser . "',NOW())";
//     $rsins = $db->Execute($qryins);
//     $rsins->Close();  
//     /* end of input data to log */
//   }
//   else
//   {
//     $data['success'] = false;
//     $data['message'] = "ACCESS DENIED";
//   }
// echo json_encode($data);
// $rs->Close();
// $db->Close();
// }
