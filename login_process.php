<?php require __DIR__.'/db.php'; require __DIR__.'/functions.php'; verify_csrf();
$email=trim($_POST['email']??''); $password=$_POST['password']??'';
$stmt=$mysqli->prepare("SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1"); $stmt->bind_param("s",$email); $stmt->execute(); $res=$stmt->get_result();
if($u=$res->fetch_assoc() and password_verify($password,$u['password'])){
  $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
  set_flash('success','Welcome back, '.$u['name'].'!'); header('Location: index.php'); exit;
}
set_flash('error','Invalid credentials'); header('Location: login.php'); exit;
