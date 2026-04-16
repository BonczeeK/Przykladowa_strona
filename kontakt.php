<?php include "gora.php"; ?>

<section class="sekcja">
    <h1>Kontakt</h1>

    <form method="post">
        <input type="text" name="imie" placeholder="Imię">
        <input type="email" name="email" placeholder="Email">
        <textarea name="wiadomosc" placeholder="Wiadomość"></textarea>
        <button type="submit">Wyślij</button>
    </form>

    <?php
    if (isset($_POST["imie"])) {
        echo "<p class='sukces'>Formularz wysłany (test)</p>";
    }
    ?>
</section>

<?php include "dol.php"; ?>
