$(document).ready(function() {
    var id, opcion;
    opcion = 4

    tablaProductos = $('#tablaProductos').DataTable({
        "ajax":{
            "url":"conexiones/crud.php",
            "method": 'POST',
            "data": {opcion:opcion},
            "dataSrc":""
        },
        "columns":[
            {"data": "id"},
            {"data": "nombre"},
            {"data": "precio"},
            {"data": "categoria"},
            {"defaultContent": "<div class='text-center'><div class='btn-group'><button class='btn btn-primary btn-sm btnEditar'><i class='material-icons'>editar</i></button><button class='btn btn-danger btn-sm btnBorrar'><i class='material-icons'>delete</i></button></div></div>"}
        ]
    });

    var fila;

    $('#formProductos').submit(function(e){
        e.preventDefault();
        nombre = $.trim($('#nombre').val());
        precio = $.trim($('#precio').val());
        categoria = $.trim($('#categoria').val());

        $.ajax({
            url:"conexiones/crud.php",
            type: "POST",
            datatype: "json",
            data: {id:id, nombre:nombre, precio:precio, categoria:categoria, opcion:opcion},
            success: function(data) {
                tablaProductos.ajax.reload(null, false);
            }
        });
        $('#modalCRUD').modal('hide');
    });

    $("#btnNuevo").click(function(){
        opcion = 1;
        $("#formProductos").trigger("reset");
        $(".modal-header").css("background-color", "#17a2b8");
        $(".modal-header").css("color","white");
        $(".modal-title").text("Alta de producto");
        $('#modalCRUD').modal('show');
    });

    $(document).on("click", ".btnEditar", function(){
        opcion = 2;
        fila = $(this).closest("tr");
        id = parseInt(fila.find('td:eq(0)').text());
        nombre = fila.find('td:eq(1)').text();
        precio = parseInt(fila.find('td:eq(2)').text());
        categoria = fila.find('td:eq(3)').text();
        $("#nombre").val(nombre);
        $("#precio").val(precio);
        $("#categoria").val(categoria);
        $(".modal-header").css("background-color", "#17a2b8");
        $(".modal-header").css("color","white");
        $(".modal-title").text("Editar producto");
        $('#modalCRUD').modal('show');
    });

    $(document).on("click", ".btnBorrar", function(){
        fila = $(this);
        id = parseInt($(this).closest('tr').find('td:eq(0)').text());
        opcion = 3;
        var respuesta = confirm("¿Esta seguro de que desea eliminar el producto con Id:"+id+"?");
        if(respuesta){
            $.ajax({
                url: "conexiones/crud.php",
                type: "POST",
                datatype: "json",
                data: {opcion:opcion, id:id},
                success: function(){
                    tablaProductos.row(fila.parents('tr')).remove().draw();
                }
            });
        }
    });


});