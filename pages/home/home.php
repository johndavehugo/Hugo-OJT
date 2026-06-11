<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->

<html lang="en">


<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>San Carlos City | Franchising</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="../../dist/css/font.css">
    <!-- BS Stepper -->
    <link rel="stylesheet" href="../../plugins/bs-stepper/css/bs-stepper.min.css">


    <!-- DataTables -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap4.css">


    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="../../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../dist/css/user_defined.css">
    <link rel="stylesheet" href="../../plugins/dropzone/min/dropzone.min.css" type="text/css" />
    <link rel="icon" type="image/png" sizes="40x16" href="../../dist/img/splogo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../../plugins/ekko-lightbox/ekko-lightbox.css">


    <!-- new -->
    <link rel="stylesheet" href="https://unpkg.com/intro.js/minified/introjs.min.css">


    <!-- Toastr -->


</head>
<!-- oncontextmenu="return false" -->


<body class="sidebar-mini layout-fixed" style="height: auto">



    <div class="wrapper">
        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="" src="../../dist/img/itcsologo.webp" alt="AdminLTELogo" height="60" width="60">
        </div>

        <!-- Navbar -->
        <nav class="main-header navbar sticky-top navbar-expand navbar-dark navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <!-- Right navbar links -->
            <div class="collapse navbar-collapse justify-content-end text-sm" id="navbarSupportedContent">
                <ul class="navbar-nav navbar-sidebar justify-content-end">
                    <!-- Notifications Dropdown Menu -->
                    <li class="nav-item">
                        <a class="nav-link text-sm" data-widget="fullscreen" href="#" role="button">
                            <i class="fas fa-expand-arrows-alt text-white"></i>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link text-sm pt-0 pb-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button">
                            <div class="image pt-0 pb-0">
                                <img src="../../dist/img/default.jfif" class="img-circle portrait-sidebar elevation-2" alt="User Image">
                            </div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink" style="background-color: #495057 !important">
                            <div class="user-panel d-flex">
                                <div class="image">
                                    <img src="../../dist/img/default.jfif" class="img-circle elevation-2" alt="User Image">
                                </div>
                                <div class="info">
                                    <a href="#" class="d-block text-white text-sm">BEN GANAGANAG</a>
                                </div>
                            </div>
                            <hr class="mt-1 mb-1">
                            <a class="nav-link text-sm sidebar-franchise-user-panel" style="padding-left: 13px;" role="button">
                                <i class="fa-solid fa-user-pen" style="background-color: rgb(16 16 16 / 42%); border-radius: 22px;padding: 7px 5px 5px 9px !important; height: 31px;"></i> &nbsp Edit Profile
                            </a>
                            <a class="nav-link text-sm" style="padding-left: 13px;" onclick="logout()" role="button">
                                <i class="fa-solid p-1 fa-right-from-bracket" style="background-color: rgb(16 16 16 / 42%); border-radius: 22px ; padding: 9px !important;"></i> &nbsp Logout
                            </a>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
        <!-- /.navbar -->

        <?php include '../../pages/sidebar/sidebar.php' ?>

        <!-- body content -->

        <div id="body_wrapper" class="content-wrapper">
            <!-- PUT THE CONTENTS HERE -->
            <div class="content">
                <h1>HOME PAGE</h1>
                <div class="row">
                    <div class="col-6">
                        <div class="card card-success card-outline">
                            <div class="card-header">
                                Add Students
                            </div>
                            <div class="card-body">
                                <form id="addStudentForm" method="post">
                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">Full Name</label>
                                        <input type="text" class="form-control" placeholder="Enter full name here..." id="add_full_name" name="add_full_name">
                                    </div>

                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">Grade</label>
                                        <select class="form-control" id="add_grade" name="add_grade">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>

                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">Section</label>
                                        <select class="form-control" id="add_section" name="add_section">
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                        </select>
                                    </div>
                                </form>
                            </div>

                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-primary" id="btn_save_student" onclick="addStudent()">Save Student</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-danger card-outline">
                            <div class="card-header">
                                Student Lists
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-striped" id="tblStudents">
                                    <thead>
                                        <tr>
                                            <th hiddden>ID</th>
                                            <th>Full Name</th>
                                            <th>Grade</th>
                                            <th>Section</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="card card-secondary card-outline">
                            <div class="card-header">
                                Edit Students
                            </div>
                            <div class="card-body">
                                <div class="card-body">
                                <form id="editStudentForm" method="post">

                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">ID</label>
                                        <input readonly type="text" class="form-control" id="edit_id" name="edit_id">
                                    </div>

                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">Full Name</label>
                                        <input type="text" class="form-control" placeholder="Enter full name here..." id="edit_full_name" name="edit_full_name">
                                    </div>

                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">Grade</label>
                                        <select class="form-control" id="edit_grade" name="edit_grade">
                                            <option value="" readonly hidden></option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>

                                    <div class="input-icon-wrapper mb-3">
                                        <label class="required">Section</label>
                                        <select class="form-control" id="edit_section" name="edit_section">
                                            <option value="" readonly hidden></option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                            </div>

                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-warning" id="btn_edit_student" onclick="editStudent()"></i>Save</button>
                            </div>
                        </div>
                    </div>


                    <div class="col-6">
                        <div class="card card-secondary card-outline">
                            <div class="card-header">
                                Related Resources
                            </div>
                            <div class="card-body">
                                <code> DATATABLE : https://datatables.net/</code>
                                <br>
                                <code> SIMPLE API : https://www.php.net/manual/en/function.json-encode.php
                                </code>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>



    </div>






    <div class="overlay" id="myOverlay">
        <div class="overlay-content">
            <img src="../../dist/img/load.gif" class="imageSpinner" alt="" srcset="">
            <!-- Your content here -->
        </div>
    </div>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
        <div class="p-3">
            <h5>Title</h5>
            <p>Sidebar content</p>
        </div>
    </aside>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <!-- To the right -->
        <div class="float-right d-none d-sm-inline">
            All rights reserved
        </div>
        <!-- Default to the left -->
        <strong>Copyright &copy; 2024 ITCSO. <a href="http://lguscc.gov.ph/">Local Goverment of San Carlos City</a></strong>.
    </footer>
    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->

    <!-- jQuery -->
    <script src="../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- BS-Stepper -->
    <script src="../../plugins/bs-stepper/js/bs-stepper.min.js"></script>


    <!-- AdminLTE App -->
    <script src="../../dist/js/adminlte.min.js"></script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap4.js"></script>


    <!-- <script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script> -->
    <script src="../../plugins/pdfmake/vfs_fonts.js"></script>
    <script src="../../plugins/dropzone/min/dropzone.min.js"></script>
    <script src="../../plugins/validate.js-master/validate.min.js"></script>
    <script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="../../plugins/fontawesomekit/a757e6f388.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js"></script>
    <script src="../../plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <!-- new  -->
    <script src="https://unpkg.com/intro.js/minified/intro.min.js"></script>



    <script>

         $(function () {
            $('#tblStudents').DataTable({
                "responsive": false,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
                "ajax": {
                    "url": "../../api/routes.php/students",
                    "type": "GET",
                    "dataSrc": "data"
                },
                "columns": [
                    { "data": "id", "visible": false },
                    { "data": "fullname" },
                    { "data": "grade" },
                    { "data": "section" },
                    { 
                        "data": null,
                        "render": function(data, type, row) {
                            return '<div style="display: flex; justify-content: center" class="dropdown"><button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>' +
                                '<div class="dropdown-menu">' +
                                '<a class="dropdown-item" href="#" onclick="fillEditForm(\'' + row.id + '\')">Edit</a>' +
                                '<a class="dropdown-item" href="#" onclick="deleteStudent(\'' + row.id + '\')">Delete</a>' +
                                '</div></div>';
                        }
                    }
                ]
            }).buttons().container().appendTo('#tblStudents_wrapper .col-md-6:eq(0)');
        });



        function addStudent() {
            const data = {
                full_name:      $('input[name=add_full_name]').val(),
                grade:          $('select[name=add_grade]').val(),
                section:        $('select[name=add_section]').val()
            };

            fetch('../../api/routes.php/add-student', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    alert(res.message);                                   
                    $('#tblStudents').DataTable().ajax.reload();                           
                    document.getElementById('addStudentForm').reset();
                } else {
                    alert('Error: ' + res.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Network error');
            });
        };

        function fillEditForm(id) {
           fetch('../../api/routes.php/students/' + id)
               .then(response => response.json())
               .then(data => {
                   if (data.status === 'success') {
                       const student = data.data;
                       $('#edit_id').val(student.id);
                       $('#edit_full_name').val(student.fullname);
                       $('#edit_grade').val(student.grade);
                       $('#edit_section').val(student.section);
                   } else {
                       alert(data.message);
                   }
               })
               .catch(error => {
                   alert('Error: ' + error);
               });
       }

       function editStudent() {
            const studentData = {
                id: $('#edit_id').val(),
                full_name: $('#edit_full_name').val(),
                grade: $('#edit_grade').val(),
                section: $('#edit_section').val()               
            };

            fetch('../../api/routes.php/edit-student', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(studentData)
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.status === 'success') {
                    $('#tblStudents').DataTable().ajax.reload();
                }
            })
            .catch(error => {
                alert('Error: ' + error);
            });
        }

        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete student ' + id + '?')) {
                fetch('../../api/routes.php/delete-student', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.status === 'success') {
                        $('#tblStudents').DataTable().ajax.reload();
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
            }
        }
    </script>


</body>

</html>