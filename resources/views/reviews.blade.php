<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reviews | MakeUpStore</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  @include('layout.navigation')

  <div class="container mt-5">
    <h2 class="mb-4 text-center ">Customer Reviews</h2>
    <div class="list-group">
      <!-- Bootstrap list-group : a vertical list of items with default padding and spacing -->
      @foreach ($reviews as $review)
        <div class="list-group-item mb-3 rounded-3">
          <!-- list-group-item Bootstrap class : styles each item in the list (border,hover effect darken) -->
          <!-- css : border, color-->
          <h5>{{ $review->user_name }} 
            <span class="badge bg-warning ">{{ $review->rating }}/5</span>
            <!-- badge : small pill or label that highlights text -->
            <!-- warning : yellow -->
          </h5>
          <p class="mb-1"><strong>Product:</strong> {{ $review->product_name }}</p>
          <p>{{ $review->comment }}</p>
        </div>
      @endforeach
    </div>
  </div>
</body>
</html>
