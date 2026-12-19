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
   MAIN CENTER LAYOUT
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

/* input focus */
.form-control:focus{
    border-color:#ff9800;
    box-shadow:0 0 8px rgba(255,152,0,0.4);
}

/* =========================
   RESULT BOX
========================= */
.result-box{
    margin-top:20px;
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
    min-height:80px;
}

.result-box:hover{
    transform:translateY(-5px);
}

/* placeholder text style */
.empty-text{
    text-align:center;
    color:#888;
}

</style>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

<div class="container-box">

<!-- 🔥 SEARCH CARD -->
<div class="search-card">

<div class="input-group">
    <input type="text" class="form-control" id="search_text" name="search_text" placeholder="Quiz Category">
</div>

</div>

<!-- 🔥 RESULT CARD -->
<div id="result" class="result-box">
    <div class="empty-text">Search Quiz Result...</div>
</div>

</div>

</div>

<script>
$(document).ready(function(){

    $('#search_text').keyup(function(){

        var txt = $(this).val();

        if(txt != ''){

            $.ajax({
                url: "result_fetch.php",
                type: "post",
                data: {search: txt},
                dataType: "text",
                success: function(data){
                    $('#result').html(data);
                }
            });

        } else {
            $('#result').html('<div class="empty-text">Search Quiz Result...</div>');
        }

    });

});
</script>

<?php
include_once("Footer.php");
?>