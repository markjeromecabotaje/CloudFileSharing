<script>
    function onSubmitUploadForm(id,modal = "main",assignedURL = "gdrive/classes/upload.php") {
        $(document).ready(function(){  

            e.preventDefault();

            $(id).on('submit',function(e) { 
                if(modal == "main") {
                var branchid = $("#rootfolder_list");
                    var file = $(".filetoupload");
                    if(branchid.val() == '1')
                    {
                        alert('Please select a branch');
                        branchid.addClass("form-control-danger");
                        return false;
                    }
                    else {
                        branchid.removeClass("form-control-danger");
                        branchid.addClass("form-control-success");
                    }
                    if(file.val() == '')
                    {
                        alert('Please choose files to upload.');
                        file.addClass("form-control-danger");
                        return false;
                    }
                    else {
                        file.removeClass("form-control-danger");
                        file.addClass("form-control-success");
                    }
                }

                $.ajax({
                        url: assignedURL, //===PHP file name====
                        data:new FormData(this),
                        processData: false,
                        contentType: false,
                        type:'POST',
                        xhr: function () {
                            var xhr = $.ajaxSettings.xhr();
                            $('#gdriveModal').modal('hide');
                            loading();
                            return xhr;  
                        }
                }).done(function (data) {
                            console.log(data);
                            success(data);
                            $('#gdrive-upload-form')[0].reset();
                            document.getElementById('file_2').value = "";
                            document.getElementById('file_3').value = "";
                            var text_done_status = '<a href="#" class="btn btn-success rounded-pill"><i class="ti-check"></i>Saved!</a>';
                            $('#text_up_status').html(text_done_status);
                            
                }).fail(function (e) {
                        error();
                });

                    
            
            });  
        });  
    
    }

</script>