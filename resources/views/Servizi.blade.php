<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>| Servizi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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

<div class="container">
<div class="row row1-custom">
<div class="col-8">
<img class="img-custom" src="./media/close-up-hands-holding-house-plants.jpg" alt="mani con un vaso in mano">
</div>
<div class="col-4">
<h2>Cosa possiamo offrirti...</h2>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Id, dolorum? Omnis nam dolorem nobis! Illo nesciunt voluptates, nostrum, quis consequatur quidem amet nihil magni earum reiciendis cumque voluptatibus quam officiis.
Lorem ipsum dolor sit amet consectetur adipisicing elit. Id, dolorum? Omnis nam dolorem nobis! Illo nesciunt voluptates, nostrum, quis consequatur quidem amet nihil magni earum reiciendis cumque voluptatibus quam officiis.
Lorem ipsum dolor sit amet consectetur adipisicing elit. Id, dolorum? Omnis nam dolorem nobis! Illo nesciunt voluptates, nostrum, quis consequatur quidem amet nihil magni earum reiciendis cumque voluptatibus quam officiis.
Lorem ipsum dolor sit amet consectetur adipisicing elit. Id, dolorum? Omnis nam dolorem nobis! Illo nesciunt voluptates, nostrum, quis consequatur quidem amet nihil magni earum reiciendis cumque voluptatibus quam officiis.
</p>
</div>
</div>
</div>
<div class=" d-flex justify-content-center ">
<hr class="w-75 mt-5"> 
</div>

<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <h2 class="text-center">I NOSTRI SERVIZI</h2>
    </div>
  </div>
  
  <div class="row mt-5 justify-content-center">
    <div class="col-12 p-0">
      <!-- RIGA DELLE CARTE -->
      <div class="row g-4"> 
        
        <!-- CARTA 1 -->
        <div class="col-12 col-md-3 d-flex justify-content-center m-0 p-0">
          <div class="card w-75">
            <a href="" class="text-decoration-none text-dark">
              <img src=".\media\arrangement-with-market-full-flowers.jpg" class="card-img-top" alt="piante in vivaio">
              <div class="card-body">
                <h5 class="card-title">Le nostre piante</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia reprehenderit accusamus repudiandae recusandae vero!</p>
              </div>
            </a> 
          </div> 
        </div>

        <!-- CARTA 2 -->
        <div class="col-12 col-md-3 d-flex justify-content-center m-0 p-0 ">
          <div class="card w-75">
            <a href="" class="text-decoration-none text-dark">
              <img src=".\media\still-life-with-gardening-objects.jpg" class="card-img-top" alt="immagine con attrezzi da giardino">
              <div class="card-body">
                <h5 class="card-title">Attrezzi</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia reprehenderit accusamus repudiandae recusandae vero!</p>
              </div>
            </a>
          </div>
        </div>

        <!-- CARTA 3 -->
        <div class="col-12 col-md-3 d-flex justify-content-center m-0 p-0">
          <div class="card w-75">
            <a href="" class="text-decoration-none text-dark">
              <img src=".\media\colorful-flower-garden.jpg" class="card-img-top" alt="immagine di un giardino">
              <div class="card-body">
                <h5 class="card-title">Progetta il tuo giardino</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia reprehenderit accusamus repudiandae recusandae vero!</p>
              </div>
            </a>
          </div>
        </div>

        <!-- CARTA 4 -->
        <div class="col-12 col-md-3 d-flex justify-content-center m-0 p-0">
          <div class="card w-75">
            <a href="" class="text-decoration-none text-dark">
              <img src=".\media\Tiny female customer reading book with good feedback.jpg" class="card-img-top" alt="immagine stilizzata con persona che pensa">
              <div class="card-body">
                <h5 class="card-title">Consigli di manutenzione</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia reprehenderit accusamus repudiandae recusandae vero!</p>
              </div>
            </a>
          </div>
        </div>

      </div>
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