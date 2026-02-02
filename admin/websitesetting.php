<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Website Settings</title>

<style>
body{
    font-family: Arial;
    background:#f7f7f7;
    padding:20px;
}
.container{
    background:#fff;
    padding:25px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}
h2{
    border-bottom:2px solid #ddd;
    padding-bottom:6px;
}
.row{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}
.form-group{
    width:48%;
}
label{
    font-weight:bold;
    display:block;
    margin-bottom:5px;
}
input,textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}
button{
    margin-top:15px;
    padding:12px 30px;
    background:#007bff;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.success{
    color:green;
    margin-bottom:15px;
}
@media(max-width:768px){
    .form-group{width:100%;}
}
</style>
</head>

<body>

<div class="container">

<p class="success" id="msg" style="display:none;">Settings Saved Successfully!</p>

<form id="settingsForm">

<h2>Website Information</h2>
<div class="row">
    <div class="form-group">
        <label>Website Name</label>
        <input type="text" id="site_name">
    </div>

    <div class="form-group">
        <label>Website URL</label>
        <input type="text" id="site_url">
    </div>

    <div class="form-group" style="width:100%">
        <label>Copyright</label>
        <input type="text" id="copyright">
    </div>
</div>

<h2>Contact Information</h2>
<div class="row">
    <div class="form-group">
        <label>Email 1</label>
        <input type="email" id="email1">
    </div>

    <div class="form-group">
        <label>Email 2</label>
        <input type="email" id="email2">
    </div>

    <div class="form-group">
        <label>Phone 1</label>
        <input type="text" id="phone1">
    </div>

    <div class="form-group">
        <label>Phone 2</label>
        <input type="text" id="phone2">
    </div>

    <div class="form-group">
        <label>FAX</label>
        <input type="text" id="fax">
    </div>

    <div class="form-group">
        <label>Whatsapp</label>
        <input type="text" id="whatsapp">
    </div>

    <div class="form-group" style="width:100%">
        <label>Address</label>
        <textarea id="address"></textarea>
    </div>
</div>

<button type="submit">Save Settings</button>

</form>
</div>

<script>
// Load saved settings
const fields = [
    "site_name","site_url","copyright",
    "email1","email2","phone1","phone2",
    "fax","whatsapp","address"
];

window.onload = () => {
    fields.forEach(f => {
        if(localStorage.getItem(f)){
            document.getElementById(f).value = localStorage.getItem(f);
        }
    });
};

// Save settings
document.getElementById("settingsForm").addEventListener("submit", function(e){
    e.preventDefault();

    fields.forEach(f => {
        localStorage.setItem(f, document.getElementById(f).value);
    });

    const msg = document.getElementById("msg");
    msg.style.display = "block";

    setTimeout(() => msg.style.display = "none", 3000);
});
</script>

</body>
</html>