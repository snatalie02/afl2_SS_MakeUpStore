<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home | MakeUpStore</title> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body> <!-- body css : bg color, font, text color black (general) -->
  <!-- @ include (blade directive) : tells Laravel to insert the contents -->
  @include('layout.navigation') 

  <div class="container text-center mt-5"> 
    <!-- .container bootstrap : centers whole content, horizontal padding, responsive max width -->
    
    <h1 class="fw-bold">Welcome to $$ MakeUpStore</h1>
    <!-- h1 css : color pink -->
    <!-- fw-bold bootstrap : font weight bold -->
    <p class="lead">Explore our new exclusive collection of beauty products </p>
    <!-- lead bootstrap : slightly larger -->
    <a href="/catalog" class="btn btn-primary mt-3 mb-3">Catalog</a>
    <!-- btn bootstrap : padding, transparant bg color-border -->
    <!-- btn primary css (override): bg color, border --> 
    <p class="lead">See what people think!</p>
    <a href="/reviews" class=" btn btn-primary mt-3">Reviews</a>
  </div>
</html>
