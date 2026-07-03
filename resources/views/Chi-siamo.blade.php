<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>| Chi-siamo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<!-- icons bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<!-- style.css -->
<link rel="stylesheet" href="/style.css">
</head>
<body>

<!-- INIZIO NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-secondary nav-custom">
<div class="d-flex mx-auto">

<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link active" aria-current="page" href="{{ route ('homepage')}}">Homepage</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="{{ route ('Servizi')}}">Servizi</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="{{ route ('chi-siamo')}}">Chi-siamo</a>
</li>

</ul>
</div>
</div>
</nav>
<!-- FINE NAVBAR -->


<div class="container-fluid">
<div class="row vh-100 justify-content-center align-items-center">
<div class="col-12">
<h1 class="text-center mt-2">
QUALCOSA SU DI NOI
</h1>
</div>
</div>
</div>

<!-- INIZIO FOOTER -->
<footer class="container-fluid">
<div class="row text-white justify-content-around footer-custom bg-secondary mt-5 align-items-center">
<div class="col-6 col-md-5 d-flex justify-content-center mt-3">
<p>Atque quas asperiores, expedita velit vel exercitationem reiciendis dolorem laboriosam ullam officiis enim libero quisquam qui impedit illo explicabo ad eaque ipsa.</p>
</div>
<div class="col-3 col-md-3 d-flex justify-content-center list-footer">
<ul>
<li>Contatti</li>
<li>Leggi anche...</li>
<li>Altro</li>
</ul>
</div>
<div class="col-3 col-md-3 d-flex justify-content-center list-footer">
<ul>
<li>Facebook <i class="bi bi-facebook"></i></li>
<li>Instagram <i class="bi bi-instagram"></i></li>
<li>Twitter <i class="bi bi-twitter-x"></i></li>
</ul>
</div>
</div>
</footer>
<!-- FINE FOOTER -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>