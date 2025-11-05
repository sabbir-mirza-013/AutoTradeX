<?php
    require "login.php";
?>

    <main>
        <div class = "wrapper-main">
            <section class = "section-default">
                <?php
                    if (isset($_SESSION['userID'])) {
                        echo '<p class="login-status"> Welcone! You are Logged in... </p>';
                    }
                ?>
            </section>
        </div>
    </main>

<?php
    require "footer.php";
?>