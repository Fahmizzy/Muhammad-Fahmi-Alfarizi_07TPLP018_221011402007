<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Tournament';
}
$current = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">UNPAM ESPORT</a>
        <nav class="navbar" aria-label="Main Navigation">
            <ul>
                <li><a href="index.php" class="nav-link <?php echo $current==='index.php'?'active':''; ?>">Home</a></li>
                <li><a href="information.php" class="nav-link <?php echo $current==='information.php'?'active':''; ?>">Information</a></li>
                <li><a href="tournament.php" class="nav-link <?php echo $current==='tournament.php'?'active':''; ?>">Tournament</a></li>
                <li><a href="team_list.php" class="nav-link <?php echo $current==='team_list.php'?'active':''; ?>">Team List</a></li>
                <li><a href="about.php" class="nav-link <?php echo $current==='about.php'?'active':''; ?>">About</a></li>
            </ul>
        </nav>
    </div>
</header>
<main class="page" id="main-content">
