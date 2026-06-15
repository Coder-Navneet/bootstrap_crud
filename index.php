<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> crud</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">PHP CRUD operation using Boostrap Model</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-dark mb-5" data-bs-toggle="modal" data-bs-target="#completmodel">
            Add new users
        </button>
        <div id="displayDataTabel" class="container mx-auto "></div>
        <!-- Modal -->
        <div class="modal fade" id="completmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="completname" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="completname" placeholder="Enter your name" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="completemail" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="completemail" placeholder="Enter your email" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="completmobile" class="form-label">Mobile No.</label>
                                <input type="text" class="form-control" name="mobile" id="completmobile" placeholder="Enter your Mobile no.">
                            </div>
                            <div class="mb-3">
                                <label for="completplace" class="form-label">Place</label>
                                <input type="text" class="form-control" name="place" id="completplace" placeholder="Enter your place">
                            </div>

                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" >Close</button>
                        <button type="button" class="btn btn-dark" onclick="adduser();">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- update model -->

        <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Update detials</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="updatename" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="updatename" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="updateemail" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="updateemail" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="updatemobile" class="form-label">Mobile No.</label>
                                <input type="text" class="form-control" name="mobile" id="updatemobile">
                            </div>
                            <div class="mb-3">
                                <label for="updateplace" class="form-label">Place</label>
                                <input type="text" class="form-control" name="place" id="updateplace">
                            </div>

                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-dark" onclick="updateDetails();">Update</button>
                        <input type="hidden" id="hiddendata">
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js" integrity="sha512-+k1pnlgt4F1H8L7t3z95o3/KO+o78INEcXTbnoJQ/F2VqDVhWoaiVml/OEHv9HsVgxUaVW+IbiZPUJQfF/YxZw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            displayData();
        });

        function displayData() {
            let displayData = "true";
            $.ajax({
                url: 'display.php',
                type: 'post',
                data: {
                    displayData: displayData
                },
                success: function(data, status) {
                    // console.log('hello');
                    $('#displayDataTabel').html(data);
                }
            });
        }

        // insert data 
        function adduser() {
            let completname = $('#completname').val();
            let completemail = $('#completemail').val();
            let completmobile = $('#completmobile').val();
            let completplace = $('#completplace').val();

            $.ajax({
                url: "insert.php",
                type: 'post',
                data: {
                    completname: completname,
                    completemail: completemail,
                    completmobile: completmobile,
                    completplace: completplace
                },
                success: function(data, status) {
                    //function to display data
                    // console.log(status);
                    $('#completmodel').modal('hide');

                    displayData()
                }
            });
        }
        // delete record 
        function DeleteUser(deleteid) {
            $.ajax({
                url: "delete.php",
                type: 'post',
                data: ({
                    deleteid: deleteid
                }),
                success: function(data, status) {
                    displayData();
                }
            });
        }

        // update function 
        function GetUpdate(updateid) {
            $('#hiddendata').val(updateid);
            $.post("update.php", {
                updateid: updateid
            }, function(data, status) {
                let userid = JSON.parse(data);
                $('#updatename').val(userid.name);
                $('#updateemail').val(userid.email);
                $('#updatemobile').val(userid.mobile);
                $('#updateplace').val(userid.place);
            });
            $('#updateModal').modal("show");

        }

        function updateDetails() {
            let updatename = $('#updatename').val();
            let updateemail = $('#updateemail').val();
            let updatemobile = $('#updatemobile').val();
            let updateplace = $('#updateplace').val();
            let hiddendata = $('#hiddendata').val();
          
            $.post("update.php", {
                updatename,
                updateemail,
                updatemobile,
                updateplace,
                hiddendata
            }, function(data, status) {
                $('#updateModal').modal('hide');
                displayData();
            })

        }
    </script>
</body>

</html>