<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMS - Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include VIEW_PATH . '/layouts/sidebar.php'; ?>

    <main class="main-content">
        <?php include VIEW_PATH . '/layouts/header.php'; ?>

        <section class="dashboard-body">
            <?php 
                if (isset($view)) {
                    include VIEW_PATH . "/modules/{$view}.php";
                }
            ?>
        </section>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>
