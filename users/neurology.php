<?php
// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../db.php"; // database connection

// Fetch Neurology department info
$dept_sql = "SELECT * FROM departments WHERE name='Neurology' LIMIT 1";
$dept_result = $conn->query($dept_sql);
$department = $dept_result->fetch_assoc();

// Fetch all doctors in Neurology
$doc_sql = "SELECT * FROM doctors WHERE department_id = ".$department['id'];
$doc_result = $conn->query($doc_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Neurology Department</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{background:#f4f4f4;color:#333;}
.container{width:95%;max-width:1200px;margin:auto;padding:20px;}
.header{display:flex;align-items:center;gap:20px;background:#007bff;color:#fff;padding:20px;border-radius:8px;margin-bottom:20px;}
.header img{width:120px;height:120px;border-radius:8px;object-fit:cover;}
.header h1{font-size:2rem;}
.description{margin-bottom:30px;font-size:1.1rem;line-height:1.6;}
.search-bar{margin-bottom:20px;text-align:center;}
.search-bar input[type="text"]{padding:10px;width:300px;border:1px solid #ccc;border-radius:4px;}
.search-bar button{padding:10px 15px;margin-left:5px;border:none;border-radius:4px;color:#fff;cursor:pointer;}
.btn-filter{background:#007bff;}
.btn-reset{background:#dc3545;}
.doctor-cards{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;}
.doctor-card{
    width:220px;
    border:1px solid #ccc;
    border-radius:8px;
    text-align:center;
    padding:15px;
    background:#fff;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none;
    color:inherit;
}
.doctor-card:hover{box-shadow:0 5px 15px rgba(0,0,0,0.2);}
.doctor-card img{width:100%;height:150px;object-fit:cover;border-radius:4px;margin-bottom:10px;}
</style>
</head>
<body>

<div class="container">

    <!-- Department Header -->
    <div class="header">
        <img src="<?php echo !empty($department['image']) ? '../uploads/'.$department['image'] : 'https://via.placeholder.com/120x120?text=Neurology'; ?>" alt="Neurology">
        <h1><?php echo htmlspecialchars($department['name']); ?></h1>
    </div>

    <!-- Department Description -->
    <div class="description">
        <?php 
            // Show description if exists; else static text
            echo isset($department['description']) ? nl2br(htmlspecialchars($department['description'])) : 'Neurology department focuses on brain, spinal cord, nerves, and muscle disorders.';
        ?>
    </div>

    <!-- Search Bar -->
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search for doctors">
        <button class="btn-filter" onclick="filterDoctors()">Filter</button>
        <button class="btn-reset" onclick="resetFilter()">Reset</button>
    </div>

    <!-- Doctor Cards -->
    <div class="doctor-cards" id="doctorCards">
        <?php 
        if($doc_result->num_rows > 0){
            while($doc = $doc_result->fetch_assoc()){
                $image = !empty($doc['image']) ? "../uploads/".$doc['image'] : "https://via.placeholder.com/220x150?text=No+image";
                ?>
                <div class="doctor-card">
                    <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($doc['name']); ?>">
                    <h3><?php echo htmlspecialchars($doc['name']); ?></h3>
                    <p>Specialization: <?php echo isset($doc['qualifications']) ? htmlspecialchars($doc['qualifications']) : 'N/A'; ?></p>
                    <p>Experience: N/A</p>
                </div>
        <?php }} else { ?>
            <p>No doctors found in this department.</p>
        <?php } ?>
    </div>

</div>

<script>
// Filter doctors by name
function filterDoctors() {
    let input = document.getElementById('searchInput').value.toLowerCase().trim();
    let cards = document.querySelectorAll('.doctor-card');

    cards.forEach(card => {
        let name = card.querySelector("h3").innerText.toLowerCase();
        card.style.display = name.includes(input) ? "" : "none";
    });
}

// Reset filter
function resetFilter() {
    document.getElementById('searchInput').value = "";
    filterDoctors();
}
</script>

</body>
</html>