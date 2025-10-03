<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba entrevista</title>

    <!-- Bootstrap css -->
    <link rel="stylesheet" type=text/css href="assets/bootstrap/css/bootstrap.min.css">

    <!-- Datatables CSS basico-->
    <link rel="stylesheet" type="text/css" href="assets/datatables/datatables.min.css">
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="main.css">
    <!-- Datatables bootstraps ccss -->
    <link rel="stylesheet" type="text/css" href="assets/datatables/DataTables-1.10.18/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
    <header>
        <h3 class="text-center"></h3>
    </header>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <button id="btnNuevo" type="button" class="btn btn-info" data-toggle="modal"><i class="material-icons">library_add</i></button>
            </div>
        </div>
    </div>

    <br>

    <div class="container caja">
        <div class="row">
            <div class="col-lg-12">
                <div class="table-responsive">
                    <table id="tablaProductos" class="table table-striped table-bordered table-condensed" style="width:100%">
                        <thead class="text-center">
                            <tr>
                                <th>Id Producto</th>
                                <th>Nombre producto</th>
                                <th>Precio</th>
                                <th>Categoria</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para crud -->
    <div class="modal fade" id="modalCRUD" tabindex="-1" role="dialog" arial-labelleadby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id=exampleModalLabel></h5>
                    <button type="button" class="close" data-dismiss="modal"" arial-label="close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="formProductos">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-10">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label for="nombre" class="form-label">Nombre</label>
                                        <input type="text" class="form-control" id="nombre" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                    <span class="input-group-text">$</span>
                                    <input type="text" class="form-control" id="precio" aria-label="Precio de producto" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="col-md-3">
                                        <label for="categoria" class="form-label">Categoria</label>
                                        <select class="form-select" id="categoria" required>
                                        <option selected disabled value="">Elija...</option>
                                        <option>Categoria 1</option>
                                        <option>Categoria 2</option>
                                        <option>Categoria 3</option>
                                        </select>
                                        <div class="invalid-feedback">
                                        El dato ingresado no es valido.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                        <button type="submit" id="btnGuardar" class="btn btn-dark">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/popper/popper.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>

    <script src="assets/datatables/datatables.min.js"></script>
    <script type="text/javascript" src="main.js"></script>

</body>
</html>