<?php require __DIR__.'/db.php'; require __DIR__.'/functions.php'; verify_csrf();
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $password=$_POST['password']??'';
if(!$name||!$email||!$password){ set_flash('error','Fill all required fields'); header('Location: register.php'); exit; }
$stmt=$mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1"); $stmt->bind_param("s",$email); $stmt->execute(); $stmt->store_result();
if($stmt->num_rows>0){ set_flash('error','Email already in use'); header('Location: register.php'); exit; }
$hash=password_hash($password,PASSWORD_BCRYPT);
$stmt=$mysqli->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?, 'customer')");
$stmt->bind_param("ssss",$name,$email,$phone,$hash); $stmt->execute();
$_SESSION['user']=['id'=>$stmt->insert_id,'name'=>$name,'email'=>$email,'role'=>'customer'];
set_flash('success','Account created!'); header('Location: index.php'); exit;
