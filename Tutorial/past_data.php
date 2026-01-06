<?php
session_start();

// Check if the category is provided in the URL
if (!isset($_GET['category'])) {
    die("No category selected.");
}

$category = $_GET['category'];  // Get the category from the query string
$uname = $_SESSION['email'];  // Assuming the session is still active and user is logged in

$host = "localhost";
$user = "root";
$pwd = "";
$db = "globe_login";

// Establish the connection
$c = mysqli_connect($host, $user, $pwd, $db);
if (!$c) {
    die("Connection failed: " . mysqli_connect_error());
}

$pastData = [];  // To store past 6 days' data for the selected category

// Determine the correct column and table to query based on the selected category
$column = '';
$table = '';

switch ($category) {
    case 'Vehicle':
        $column = 'vehicle_meta_count';
        $table = 'vehicle';
        break;
    case 'Food':
        $column = 'food_meta_count';
        $table = 'food';
        break;
    case 'Appliances':
        $column = 'appliances_meta_count';
        $table = 'appliances';
        break;
    case 'Garbage':
        $column = 'garbage_meta_count';
        $table = 'garbage';
        break;
    default:
        die("Invalid category selected.");
}

// Query past 6 days' metacounts for the selected category
for ($i = 6; $i >= 1; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));  // Calculate past date

    // Prepare and execute the SQL statement
    $stmt = $c->prepare("SELECT $column FROM $table WHERE Datea = ? AND User_Id = ?");
    $stmt->bind_param("ss", $date, $uname);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $pastData[] = $row[$column];  // Store the metacount for the day
    } else {
        $pastData[] = 0;  // If no data, store 0
    }
    $stmt->close();
}


// Close the database connection
mysqli_close($c);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pract.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nerko+One&display=swap" rel="stylesheet">


<link href="https://fonts.googleapis.com/css2?family=Nerko+One&family=Protest+Guerrilla&display=swap" rel="stylesheet">
    
    <title>Past 6 Days Data for <?php echo $category; ?></title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
    
        
      
    margin: 0;
    padding: 0;
    background-color: #f0f0f0;
}


.navbar {
    display: flex;
justify-content: space-between;
align-items: center;
background-color: #333;
padding: 10px 20px;
color: #fff;
max-height: 70px;
/* position: fixed; Stick the navbar at the top */
  /* z-index: 1000; Ensure it's on top of other content */


}



.navbar .logo {
    display: flex;
    align-items: center;
}
.navbar .logo img {

width: 120px; /* Set the logo width */
height: 120px; /* Set the logo height */
margin-right: -18px;
filter: invert(1);
}
.navbar .text {
    font-size: 30px;
    
        font-family: "Protest Guerrilla", sans-serif;
        font-weight: 400;
        font-style: normal;
      
    
    
}
.navbar .tabs {
    display: flex;
    justify-content: center;
    flex-grow: 1;


    font-family: "Nerko One", cursive;
        font-weight: 400;
        font-style: normal;
      
}
.navbar .tabs a {
    color: #fff;
    text-decoration: none;
    padding: 10px 20px;
    font-size: 25px;
}
.navbar .tabs a:hover {
    background-color: #575757;
    border-radius: 5px;
}

#menu{
    height: 35px;
    width: 35px;
    
    filter: invert(1);
}

.navbar .dropdown {
    position: relative;
    display: inline-block;
}
.navbar .dropdown button {
    background-color: #333;
    color: #fff;
    padding: 10px 20px;
    font-size: 18px;
    border: none;
    cursor: pointer;
}
.navbar .dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}
.navbar .dropdown-content a {

    font-family: "Nerko One", cursive;
    font-weight: 400;
    font-style: normal;
    font-size: 25px;

    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}
.navbar .dropdown-content a:hover {
    background-color: #ddd;
}
.navbar .dropdown:hover .dropdown-content {
    display: block;
}
.navbar .dropdown:hover button {
    background-color: #575757;
}

@media screen and (max-width: 768px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
    }
    .navbar .tabs {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
    }
    .navbar .tabs a {
        padding: 10px;
        width: 100%;
        text-align: left;
    }
    .navbar .dropdown {
        width: 100%;
    }
    .navbar .dropdown button {
        width: 100%;
        text-align: left;
    }
    .navbar .dropdown-content {
        min-width: 100%;
    }
}
        .chart-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        canvas {
            width: 300px !important;
            height: 300px !important;
        }
    </style>
</head>
<body>
<div class="navbar">
        <div class="logo">
            <img src="logo1-Photoroom.png"  alt="Logo"></div>
            <div class="text">Cool The Globe</div>
        
        <div class="tabs">
        <a href="http://localhost/Tutorial/home.php">Home</a>
            <a href="http://localhost/Tutorial/temp_my_score.php">My Score</a>
            <a href="http://localhost/Tutorial/gallary.php">Gallery</a>
            <a href="http://localhost/Tutorial/about.php">About</a>
        
        </div>
        <div class="dropdown">
        <button><img id = "menu" src="iconimage/menu.png"></button>
            <div class="dropdown-content">
                <a href="http://localhost/Tutorial/log_sign.php">Login</a>
                <a href="http://localhost/Tutorial/logout.php">Logout</a>
            </div>
        </div>
    </div>

<h1>Past 6 Days Data for <?php echo $category; ?></h1>

<div class="chart-container">
    <canvas id="barChart"></canvas>
</div>

<script>
    // PHP data in JavaScript
    var pastData = <?php echo json_encode($pastData); ?>;

    var barCtx = document.getElementById('barChart').getContext('2d');
    var barChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Day 6', 'Day 5', 'Day 4', 'Day 3', 'Day 2', 'Day 1'],
            datasets: [{
                label: '<?php echo $category; ?> Metacount',
                backgroundColor: '#FF6384',
                data: pastData  // PHP injects the past data here
            }]
        },
        options: {
            responsive: true
        }
    });
</script>

</body>
</html>
