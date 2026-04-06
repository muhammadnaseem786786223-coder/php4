<!DOCTYPE html>
<html>
<head>
    <title>Dawn News</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Dawn News</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Politics</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Sports</a></li>
            </ul>
        </div>

        <!-- Date -->
        <span class="text-white">
            <?php echo date("l, F j, Y"); ?>
        </span>
    </div>
</nav>

<div class="container mt-4">
  </div> <!-- container end -->

<footer class="bg-dark text-white text-center p-3 mt-5">
    <p>© 2026 Dawn News. All Rights Reserved.</p>
</footer>

</body>
</html>