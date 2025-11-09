<?php require "partials/header.php"; ?>
<?php require "partials/nav.php"; ?>

    <main class="px-0 py-2 text-left">
        <h1 class="display-5 fw-bold text-body-emphasis">Welcome to Simple Portfolio</h1>
        <div class="col-lg-6 my-4">
            <p class="lead mb-4">
                This is just simple portfolio created to practice PHP Routing.
            </p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-start">
                <a href="/portfolio" type="button" class="btn btn-primary btn-lg px-4 gap-3">Portfolio</a>
                <a href="/about" type="button" class="btn btn-outline-secondary btn-lg px-4">About</a>
            </div>
        </div>
    </main>

<?php require "partials/footer.php"; ?>