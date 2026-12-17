<h1>Garagescu</h1>
<span> - deschide/inchidere prin RabbitMQ cu protocol MQTT - </span>

<main>
    <section class="container">
        <h1>Garaju de jos</h1>

        <?php
            if($error) {
                echo <<<EOL
                    <div class="error">$error</div>
                EOL;
            }

            if(!empty($_SESSION["message"])) {
                $message = $_SESSION["message"];
                echo <<<EOL
                    <div class="success">$message</div>
                EOL;
                $_SESSION["message"] = null;
            }
        ?>

        <form method="POST" aria-disabled="true">
            <button type="submit" name="button_pushed" value="open/close" id="open/close">Deschide/Inchide</button>
        </form>
    </section>
    <section>
        <h1>Garaju de sus</h1>

        <i>to be continued</i>
    </section>
</main>

<footer>
    pentru orice problema <a href="tel:0752096360">thepdi</a>
</footer>

<script>
    document.getElementById("open/close").addEventListener("click", () => {
        if (!confirm("Sigur vrei sa deschizi sau sa deschizi/inchizi garaju de jos?")) {
            event.preventDefault();
        }
    });
</script>