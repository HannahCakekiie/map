<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "world_db"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search_query = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$is_searching = ($search_query !== '');

if ($is_searching) {
    $sql = "SELECT * FROM countries WHERE name LIKE '%$search_query%' LIMIT 1";
} else {
    $sql = "SELECT * FROM countries";
}

$result = $conn->query($sql);

if (!$result) {
    die("Data Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Explorer</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-examples/assets/dist/css/bootstrap.min.css">
    
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        body {
            display: flex;
            flex-direction: column;
            background-color: #fafff9; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        main {
            flex: 1 0 auto;
            padding: 40px 0;
        }

        .navbar {
            background-color: #4ed9be !important;
            border-bottom: 5px solid rgb(16, 37, 75);
        }

        #myCarousel {
            width: 100%;
            max-width: 1000px; 
            height: 550px;     
            margin: 0 auto;
            position: relative;
            border: 8px solid rgb(16, 37, 75); 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3); 
            border-radius: 20px;            
            overflow: hidden;
            background-color: #000;
        }

        .carousel-inner, .carousel-item {
            height: 100%;
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            display: block;
        }

        .carousel-caption {
            position: absolute;
            bottom: 40px; 
            left: 50%;
            transform: translateX(-50%);
            padding: 0;
            width: auto;
            z-index: 10;
        }

        .country-info-box {
            background-color: rgba(78, 217, 190, 0.95);
            color: white;
            padding: 15px 45px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            border: 2px solid white;
            border-radius: 8px;
        }

        .country-name {
            font-weight: 900;
            font-size: 1.8rem; 
            text-transform: uppercase;
            margin: 0;
        }

        .capital-name {
            font-size: 1.1rem;
            margin: 0;
            color: rgb(16, 37, 75); 
        }

        footer {
            background-color: #4ed9be !important;
            border-top: 5px solid rgb(16, 37, 75);
            flex-shrink: 0;
        }

        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: rgba(67, 68, 71, 0.86);
            border-radius: 50%;
            padding: 25px;
        }

        @media (max-width: 768px) {
            #myCarousel { height: 400px; border-width: 5px; }
            .country-name { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
     <form class="d-flex mx-auto" role="search" method="GET" action="">
      <input class="form-control me-2" type="search" name="search" placeholder="Search Country" value="<?php echo htmlspecialchars($search_query); ?>">
      <button class="btn btn-light" type="submit">Search</button>
    </form>
  </div>
</nav>

<main>
    <div id="myCarousel" class="carousel" <?php echo !$is_searching ? 'data-bs-ride="carousel"' : ''; ?>>
        <div class="carousel-inner">
            <?php 
            if ($result && $result->num_rows > 0):
                $active_class = "active";
                while($row = $result->fetch_assoc()): 
            ?>
                <div class="carousel-item <?php echo $active_class; ?>">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <div class="carousel-caption">
                        <div class="country-info-box text-center">
                            <h2 class="country-name"><?php echo strtoupper($row['name']); ?></h2>
                            <p class="capital-name">Capital: <?php echo $row['capital']; ?></p>
                        </div>
                    </div>
                </div>
            <?php 
                $active_class = ""; 
                endwhile; 
            else: ?>
                <div class="carousel-item active">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <div class="alert alert-dark text-center">No results found.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!$is_searching && $result->num_rows > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        <?php endif; ?>
    </div>
</main>

<footer class="py-3 mt-auto">
  <p class="text-center text-dark mb-0">&copy; 2026 Country Map Explorer</p>
</footer>

<script src="bootstrap-5.3.8-examples/assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>