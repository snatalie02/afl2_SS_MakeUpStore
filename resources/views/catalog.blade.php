<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Catalog | MakeUpStore</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  @include('layout.navigation')

  <div class="container mt-5">
    <h2 class="mb-4 text-center">Our Makeup Catalog</h2>

    <div class="row"> <!-- Bootstrap grid row horizontally : Each column inside (.col-*) must be wrapped in a .row-->
      @foreach ($products as $product) <!-- loop directives for each $products data passed from controller, as $product this file (represents a single product object) -->
        <div class="col-sm-6 col-md-4 mb-4">
          <!-- default col bootstrap for xs : makes it full width -->
          <!-- col-sm-6 bootstrap : 2 columns per row on small screens -->
          <!-- col : element inside bootstrap grid, sm : small screen, 6 : bootstrap's grid based on 12 column system, so 12/6 : 2 column per row-->
          <!-- col-md-4 bootstrap : 3 columns per row on medium & larger screens-->
          <!-- col : element inside bootstrap grid, md : medium breakpoint , 4 : bootstrap's grid based on 12 column system, so 12/4 : 3 column per row-->
          <div class="card h-100 text-center p-3">
            <!-- card -->
            <!-- h-100 : makes card full height of parent column -->
            <!-- p-3 : padding -->
            <div class="card-body">
              <!-- bootstrap used inside .card : padding -->
              <h5 class="card-title fw-bold text-capitalize">{{ $product->name }}</h5>
              <!--ccard-title : Bootstrap class for card headings, adjusts font size and spacing -->
              <!-- For each $product, Laravel automatically inserts data into the placeholders --> 
              <p class="card-text">{{ $product->brand }}</p>
              <!-- card-text : Bootstrap class that adds spacing and typography styling inside a card -->
              <p class="text-muted small">{{ $product->category }}</p>
              <!-- text-muted : Bootstrap makes text gray -->
              <!-- small : makes text smaller than normal paragraph.-->
              <p class="fw-bold text-danger">${{ number_format($product->price, 2) }}</p>
              <!-- number_format() : formats the number to 2 decimal places-->
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</body>
</html>
