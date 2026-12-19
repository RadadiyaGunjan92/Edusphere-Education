<style>
.global-back-btn{
    position: fixed;
    top: 110px;
    left: 15px;
    background: linear-gradient(45deg,#ff3b3b,#ff7a00);
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 50px;
    cursor: pointer;
    z-index: 9999;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    transition:0.3s;
}

.global-back-btn:hover{
    transform: scale(1.1);
}
</style>

<!-- <button class="global-back-btn" onclick="goBackPage()">
    ← Back
</button> -->

<script>
function goBackPage(){
    window.history.back();
}
</script>