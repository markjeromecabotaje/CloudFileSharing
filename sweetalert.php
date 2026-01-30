
<script>
function success(message = "saved"){
    setTimeout(function(){
        Swal.fire({
            position: "Center",
            icon: "success",
            title: "Successfully " + message,
            showConfirmButton: false,
            allowOutsideClick : false,
            timer: 1500
        });
	}, 1000);
}

function error(message = "Please Contact IT"){
    setTimeout(function(){
        Swal.fire({
            position: "center",
            icon: "danger",
            title: "Ooops Something went wrong " + message,
            showConfirmButton: false,
            allowOutsideClick : false,
            timer: 1500
        });
	}, 1000);
}

function loading(){
    Swal.fire({
        position: "center",
        html: '<img src="assets/images/loading.gif" width="400px" height="200px">',
        title: "Loading...",
        showConfirmButton: false,
        allowOutsideClick : false,
    });
}

</script>