<main>
    <div class="container">
        <h1>Credentials</h1>

        <?php

            if($error) {
                echo <<<EOL
                    <div class="error">$error</div>
                EOL;
            }

        ?>

        <form method="POST">
            <input type="text" name="name" id="name">
            <input type="password" name="password" id="password">
            <button type="submit">Submit</button>
        </form>
    </div>
</main>

<script>

</script>