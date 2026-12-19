<?php
include_once("Header.php");
include_once("../DB_Files/db.php");
?>
<?php include("back-button.php"); ?>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<style>

/* =========================
   GLOBAL
========================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* =========================
   MAIN CENTER WRAPPER
========================= */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px 30px;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;
}

/* container */
.container-box{
    width:100%;
    max-width:900px;
}

/* =========================
   SEARCH CARD
========================= */
.search-card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
}

.search-card:hover{
    transform:translateY(-5px);
}

/* input */
.form-control{
    border-radius:10px !important;
    padding:10px;
}

/* =========================
   RESULT CARD
========================= */
.result-box{
    margin-top:20px;
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
}

.result-box:hover{
    transform:translateY(-5px);
}

/* input focus */
.form-control:focus{
    border-color:#ff9800;
    box-shadow:0 0 8px rgba(255,152,0,0.4);
}

.add-btn{
    position:fixed;
    bottom:25px;
    right:25px;
}

.add-btn button{
    border:none;
    padding:12px 18px;
    border-radius:50px;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    font-weight:bold;
}


</style>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

<div class="container-box">

<!-- 🔥 SEARCH CARD -->
<div class="search-card">

<div class="input-group mb-3">
    <input type="text" class="form-control" id="search_text" name="search_text" placeholder="Student ID">
</div>

</div>

<!-- 🔥 RESULT BOX -->
<div id="result" class="result-box"></div>

</div>
</div>
<a href="addStudent.php" class="add-btn">
<button>➕ Add Student</button>
</a>
<script>
$(document).ready(function(){

    $('#search_text').keyup(function(){

        var txt = $(this).val();

        if(txt != ''){

            $.ajax({
                url: "student_fetch.php",
                type: "post",
                data: {search: txt},
                dataType: "text",
                success: function(data){
                    $('#result').html(data);
                }
            });

        } else {
            $('#result').html('');
        }

    });

});
</script>

<?php
include_once("Footer.php");
?>