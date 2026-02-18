<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eco-Friendly Electric Bill App</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
  <body style="background-color: #355E3B;">
  <div class="container py-5">
     <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card shadow-sm" style="background-color: #AFE1AF;">
      <div class="card-body">
        <h1 class="h4 fw-bold mt-2 text-center text-success">Eco-Friendly Electric Bill App</h1>
        <form id="billForm" class="mt-4" method="GET" action="">
        <div class="mb-3">
          <label for="consumerName" class="form-label">Consumer Name:</label>
          <input type="text" class="form-control" id="consumerName" name="consumerName" required>
        </div>
        <div class="mb-3">
          <label for="previousReading" class="form-label">Previous Reading (kWh):</label>
          <input type="number" class="form-control" id="previousReading" name="previousReading" required>
        </div>
        <div class="mb-3">
          <label for="currentReading" class="form-label">Current Reading (kWh):</label>
          <input type="number" class="form-control" id="currentReading" name="currentReading" required>
        </div>
        <div class="mb-3">
          <label for="customerType" class="form-label">Customer Type:</label>
          <select class="form-select" id="customerType" name="customerType" required>
          <option value="Residential">Residential</option>
          <option value="Commercial">Commercial</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success w-100">Calculate Bill</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['consumerName'])) {
          $consumerName = $_GET['consumerName'];
          $previousReading = $_GET['previousReading'];
          $currentReading = $_GET['currentReading'];
          $customerType = $_GET['customerType'];

          if ($currentReading < $previousReading) {
            echo '<div class="alert alert-danger mt-3">Invalid Reading: Current reading cannot be lower than previous.</div>';
          } else {
            $usage = $currentReading - $previousReading;
            $rate = ($usage <= 200) ? 10.00 : 15.00;
            $totalBill = $usage * $rate;

            if ($customerType == "Commercial") {
              $totalBill += 500; // Add surcharge for commercial
            }
            echo '<div class="alert alert-success mt-3">';
            echo '<h3 class="fw-bold text-center"><u>BILL SUMMARY:</u></h3>';
            echo '<p><b>Consumer Name: </b><i>' . htmlspecialchars($consumerName) . '</i></p>';
            echo '<p><b>Customer Type: </b><i>' . htmlspecialchars($customerType) . '</i></p>';
            echo '<p><b>Usage (kWh): </b><i>' . htmlspecialchars($usage) . ' kWh' . '</i></p>';
            echo '<p><b>Rate per kWh: </b><i>' . '₱' . htmlspecialchars($rate) . '</i></p>';
            echo '<p><b>Total Bill: </b><i>' . '₱' . htmlspecialchars($totalBill) . '</i></p>';
            echo '</div>';
          }
        }
        ?>

      </div>
      </div>
    </div>
    </div>
  </div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>