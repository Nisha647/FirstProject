<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../db.php"; // database connection

// Fetch all doctors with their department names
$doctor_sql = "
    SELECT doctors.*, departments.name AS department_name, departments.image AS department_image
    FROM doctors
    JOIN departments ON doctors.department_id = departments.id
";
$doctor_result = $conn->query($doctor_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Appointment | Find Doctors</title>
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
.btn-search{background:#007bff;}
.btn-reset{background:#dc3545;}
.doctor-cards{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;}
.doctor-card{
    width:300px;
    border:1px solid #ccc;
    border-radius:8px;
    padding:15px;
    background:#fff;
    transition:0.3s;
}
.doctor-card:hover{box-shadow:0 5px 15px rgba(0,0,0,0.2);}
.doctor-card img.doctor-img{width:80px;height:80px;border-radius:50%;object-fit:cover;float:left;margin-right:15px;}
.doctor-card img.dept-img{width:25px;height:25px;border-radius:50%;object-fit:cover;vertical-align:middle;margin-left:5px;}
.doctor-info{overflow:hidden;}
.doctor-info h3{margin:0 0 5px 0;}
.doctor-info p{margin:3px 0;}
.button-group{margin-top:10px;}
.button-group a{
    padding:5px 10px;
    text-decoration:none;
    border-radius:4px;
    color:#fff;
    margin-right:5px;
}
.read-more{background:#007bff;}
.book-apt{background:#00b894;}
</style>
</head>
<body>

<div class="container">

    <!-- Back button -->
    <a class="back-btn" href="index.php">← Back</a>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search Doctor's Name or Department" onkeypress="if(event.key==='Enter') filterDoctors()">
        <button class="btn-search" onclick="filterDoctors()">Search</button>
        <button class="btn-reset" onclick="resetFilter()">Reset</button>
    </div>

    <div class="doctor-cards" id="doctorCards">
        <?php 
        if($doctor_result->num_rows > 0){
            while($doctor = $doctor_result->fetch_assoc()){ 
                $doctor_image = !empty($doctor['image']) ? "../uploads/".$doctor['image'] : "https://via.placeholder.com/80?text=No+image";
                $dept_image = !empty($doctor['department_image']) ? "../uploads/".$doctor['department_image'] : "https://via.placeholder.com/25?text=D";
                ?>
                <div class="doctor-card">
                    <img class="doctor-img" src="<?php echo $doctor_image; ?>" alt="<?php echo htmlspecialchars($doctor['name']); ?>">
                    <div class="doctor-info">
                        <h3><?php echo htmlspecialchars($doctor['name']); ?></h3>
                        <p>
                            <strong><?php echo htmlspecialchars($doctor['department_name']); ?></strong>
                            <img class="dept-img" src="<?php echo $dept_image; ?>" alt="<?php echo htmlspecialchars($doctor['department_name']); ?>">
                        </p>
                        <p><strong>Qualifications:</strong> <?php echo htmlspecialchars($doctor['qualifications']); ?></p>
                    </div>
                    <div class="button-group">
                        <a href="doctor.php?id=<?php echo $doctor['id']; ?>" class="read-more">Read More</a>
                        <a href="bookAppointments.php?doctor_id=<?php echo $doctor['id']; ?>" class="book-apt">Book Appointment</a>
                    </div>
                </div>
        <?php } 
        } else { ?>
            <p>No doctors found.</p>
        <?php } ?>
    </div>

</div>

<script>
function filterDoctors() {
    let input = document.getElementById('searchInput').value.toLowerCase().trim();
    let cards = document.querySelectorAll('.doctor-card');

    cards.forEach(card => {
        let name = card.querySelector(".doctor-info h3").innerText.toLowerCase().trim();
        let dept = card.querySelector(".doctor-info p strong").innerText.toLowerCase().trim();
        
        if(name.includes(input) || dept.includes(input)){
            card.style.display = "flex"; // maintain flex layout
        } else {
            card.style.display = "none";
        }
    });
}

function resetFilter() {
    document.getElementById('searchInput').value = "";
    filterDoctors();
}
</script>

</body>
</html>