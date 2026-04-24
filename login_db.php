<?php
include("includes/connection.php");

$username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING));
$password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));

if ($username == "") {
	$_SESSION['msg'] = "missing_username";
	$_SESSION['class'] = "danger";
	error_log("[LOGIN] Tentativa sem usuário informada. IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
	header("Location:index.php");
	exit;
} else if ($password == "") {
	$_SESSION['msg'] = "missing_password";
	$_SESSION['class'] = "danger";
	error_log("[LOGIN] Tentativa sem senha informada para usuário {$username}. IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
	header("Location:index.php");
	exit;
} else {
	$stmt = $mysqli->prepare("SELECT id, username, password FROM tbl_admin WHERE username = ?");
	if ($stmt === false) {
		error_log("[LOGIN] Erro ao preparar statement: " . $mysqli->error);
		$_SESSION['msg'] = "4";
		$_SESSION['class'] = "danger";
		header("Location:index.php");
		exit;
	}

	$stmt->bind_param("s", $username);
	$stmt->execute();
	$result = $stmt->get_result();
	$stmt->close();

	if ($result && $result->num_rows > 0) {
		$row = $result->fetch_assoc();
		if (password_verify($password, $row['password'])) {
			$_SESSION['id'] = $row['id'];
			$_SESSION['admin_name'] = $row['username'];
			$_SESSION['msg'] = "login_success";
			$_SESSION['class'] = "success";
			header("Location:home.php");
			exit;
		} else {
			$_SESSION['msg'] = "invalid_password";
			$_SESSION['class'] = "danger";
			error_log("[LOGIN] Senha incorreta para usuário {$username}. IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
			header("Location:index.php");
			exit;
		}
	} else {
		$_SESSION['msg'] = "user_not_found";
		$_SESSION['class'] = "danger";
		error_log("[LOGIN] Usuário não encontrado: {$username}. IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
		header("Location:index.php");
		exit;
	}
}
