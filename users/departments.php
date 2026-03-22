<?php
// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../db.php"; // database connection

// Fetch all unique departments
$dept_sql = "SELECT DISTINCT name, image FROM departments";
$dept_result = $conn->query($dept_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Appointment | Departments</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
.container{width:95%;margin:auto;padding:20px;}
.back-btn{
    display:inline-block;
    margin-bottom:15px;
    padding:8px 12px;
    background:#555;
    color:#fff;
    border-radius:4px;
    text-decoration:none;
    cursor:pointer;
}
.search-bar{margin-bottom:20px;text-align:center;}
.search-bar input[type="text"]{padding:10px;width:300px;border:1px solid #ccc;border-radius:4px;}
.search-bar button{padding:10px 15px;margin-left:5px;border:none;border-radius:4px;color:#fff;cursor:pointer;}
.btn-filter{background:#007bff;}
.btn-reset{background:#dc3545;}
.department-cards{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;}
.department-card{
    width:200px;
    border:1px solid #ccc;
    border-radius:8px;
    text-align:center;
    padding:15px;
    background:#f9f9f9;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none; 
    color:inherit;
}
.department-card:hover{box-shadow:0 5px 15px rgba(0,0,0,0.2);}
.department-card img{width:100%;height:150px;object-fit:cover;border-radius:4px;margin-bottom:10px;}
</style>
</head>
<body>

<div class="container">

    <a class="back-btn" href="index.php">← Back</a> <!-- Back button -->

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search for department">
        <button class="btn-filter" onclick="filterDepartments()">Filter</button>
        <button class="btn-reset" onclick="resetFilter()">Reset</button>
    </div>

    <div class="department-cards" id="departmentCards">
        <?php 
        if($dept_result->num_rows > 0){
            while($dept = $dept_result->fetch_assoc()){ 
                $image = !empty($dept['image']) ? "../uploads/".$dept['image'] : "https://via.placeholder.com/200x150?text=No+image";
                $deptName = urlencode($dept['name']); // safe for URL
                ?>
                <a href="<?php 
                        // Link Neurology to neurology.php, others to doctors.php
                        echo ($dept['name'] == 'Neurology') ? 'neurology.php' : 'doctors.php?department='.$deptName; 
                    ?>" class="department-card">
                    <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($dept['name']); ?>">
                    <h3><?php echo htmlspecialchars($dept['name']); ?></h3>
                </a>
        <?php } 
        } else { ?>
            <p>No departments found.</p>
        <?php } ?>
    </div>

</div>

<script>
// Filter departments by typing
function filterDepartments() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('.department-card');

    cards.forEach(card => {
        let name = card.querySelector("h3").innerText.toLowerCase();
        card.style.display = name.includes(input) ? "" : "none";
    });
}

// Reset filter
function resetFilter() {
    document.getElementById('searchInput').value = "";
    filterDepartments();
}
</script>

</body>
</html>