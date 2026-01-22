<?php
session_start();
require('konf.php');
global $connect;
if (isset($_SESSION['tuvastamine'])) {
    header('Location: registreerimine.php');
    exit();
}
if (!empty($_POST['login']) && !empty($_POST['pass'])) {
    $login = htmlspecialchars(trim($_POST['login']));
    $pass = htmlspecialchars(trim($_POST['pass']));
    $sool = 'taiestisuvalinetekst';
    $kryp = crypt($pass, $sool);
    $paring = "SELECT * FROM kasutajad WHERE kasutaja='$login' AND parool='$kryp'";
    $valjund = mysqli_query($connect, $paring);
    if (mysqli_num_rows($valjund) == 1) {
        $row = mysqli_fetch_assoc($valjund);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['kasutaja'] = $row['kasutaja'];
        $_SESSION['tuvastamine'] = true;

        header('Location: registreerimine.php');
        exit;
    } else {
        echo "kasutaja või parool on vale";
    }

}
?>
<!doctype html>
<html lang="et">
<head>
    <title>Logi sisse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include("header.php");
include("nav.php");
?>
<main>
    <h1>Logi sisse</h1>
    <form action="?" method="post">
        <dl>
            <dt><label for="login">Kasutajanimi: </label></dt>
            <dd><input type="text" name="login" id="login"></dd>
            <dt><label for="pass">Parool: </label></dt>
            <dd><input type="password" name="pass" id="pass"></dd>
            <dt><input type="submit" value="Logi sisse"></dt>
        </dl>
    </form>
</main>
<?php
if(isset($error)) echo $error;
include("footer.php");
?>
</body>
</html>