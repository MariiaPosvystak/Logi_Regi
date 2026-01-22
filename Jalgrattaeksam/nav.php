<nav class="nav">
    <ul>
        <li><a href="registreerimine.php">Registration</a></li>
        <?php
        if (isset($_SESSION['kasutaja']) && $_SESSION['kasutaja'] === 'admin') {
            echo '<li><a href="Teooriaeksam.php">Teooria eksam</a></li>';
            echo '<li><a href="Slaalom.php">Slaalom</a></li>';
            echo '<li><a href="Ringtee.php">Ringtee</a></li>';
            echo '<li><a href="Tanav.php">Tänavasõit</a></li>';
            echo '<li><a href="admin.php">Lubadeleht</a></li>';
        }
        if (isset($_SESSION['kasutaja']) && $_SESSION['kasutaja'] !== 'admin') {
            echo '<li><a href="Lubadeleht.php">Lubadeleht</a></li>';
        }
        if (isset($_SESSION['kasutaja'])) {
            echo '<li class="login"><a href="logout.php">Logi välja</a></li>';
            echo '<p id="nav">Tere, ' . htmlspecialchars($_SESSION['kasutaja']).'</p>';
        } else {
            echo '<li><a href="Lubadeleht.php">Lubadeleht</a></li>';
            echo '<li><a href="reg.php">Loo konto</a></li>';
            echo '<li><a href="login.php">Logi sisse</a></li>';
        }
        ?>
    </ul>
</nav>
