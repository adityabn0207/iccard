<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">



<div class="container col-md-12" >
      <h3>KEYCARD DATA</h3>
      <button type="button" class="btn btn-success" onclick="add()" >
        <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>ADD
      </button>
      <br>
      <br>
      <table id="table1" class="table table-hover table-bordered" >
          <thead class="thead-dark">
            <tr>
              <th>Card NO</th>
              <th>NO SIP</th>
              <th>Receive</th>
              <th>QTY</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="divWithData">

          </tbody>
          <tfoot>
            <tr>
              <th>Card NO</th>
              <th>NO SIP</th>
              <th>Receive</th>
              <th>QTY</th>
              <th>Action</th>
            </tr>
          </tfoot>
      </table>
    </div>

    <!-- JS link -->
    <script src="<?php echo base_url('assets/jquery/jquery-3.3.1.js');?>"></script>
    <script src="<?php echo base_url('assets/jquery/jquery-ui.js');?>"></script>
    <script src="<?php echo base_url('assets/bootstrap/js/bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jquery.dataTables.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.buttons.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.html5.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.print.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.colVis.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jszip.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/pdfmake.js'); ?>"></script>



    <!-- JavaScript-->
    <script type="text/javascript">
      var save_method;
      var t;
      $(document).ready(function(){
        drop();
        show_data();

        $('#receive').datepicker(
          {
            dateFormat: 'yy-mm-dd',
            inline: true,
            changeMonth: true,
            changeYear: true
          });


        t = $('#table1').DataTable({
          dom: 'lBfrtip',
          buttons: [
              {
                extend: 'print',
                exportOptions: {columns: [0,1,2,3]}
              },
              {
                extend: 'excel',
                exportOptions: {columns: [0,1,2,3]}
              },
              'colvis'
            ],
          "columnDefs": [{
              "targets": [ -1 ],
              "orderable": false,
              "searchable": false
          }],
          "lengthMenu": [[10, 25, 100, -1], [10, 25, 100, "All"]],
          "displayLength": 10

        });
      });

      function reloadtbl() {
        t.clear();
        show_data();
      }

      function show_data(){
        $.ajax({
               type  : 'ajax',
               url   : '<?php echo base_url('Inside/GetCardData');?>',
               async : true,

               dataType : 'json',
               success : function(data){

                 if(data!='')
                 {
                  for(i=0; i<data.length; i++)
                  {
                    t.row.add([
                      data[i].cardno,
                      data[i].nosip,
                      data[i].receive,
                      data[i].qty,
                      "<a href='javascript:;' class='btn btn-info btn-sm glyphicon glyphicon-pencil card_edit' data='"+data[i].cardno+"'>Edit</a>"
                      +
                      "<a href='javascript:;' class='btn btn-danger btn-sm glyphicon glyphicon-trash card_hapus' data='"+data[i].cardno+"'>Delete</a>"
                    ]);
                  }
                }
                else
                {
                   $('#table1').html('<h3>No Data</h3>');
                }
                   t.draw();
               }
           });
      }

      function drop(){
        $.ajax({
          url: '<?php echo base_url('Inside/dropnosip');?>',
          type: 'AJAX',
          dataType: 'json',
          success: function(data) {
            $('#nosip option').remove();
            $('#nosip').append("<option value='0'>- Select No SIP -</option>");
            for(i=0; i<data.length; i++)
            {
              $('#nosip').append("<option value='"+data[i].nosip+"'>"+data[i].nosip+"</option>");
            }

          },
          error: function(jqXHR, textStatus, errorThrown) {
            alert('Error Populate data to dropdown');
          }
        })
      }

      function add(){
        save_method = 'add';
        $('#FormAdd')[0].reset();
        $('#ModalAdd').modal({backdrop: "static"});

      }

      function save(){
        var url;
        var x = document.forms["FormAdd"]["cardno"].value;
        var y = document.forms["FormAdd"]["qty"].value;
        var z = document.forms["FormAdd"]["nosip"].value;

        if(save_method == 'add'){
          url = '<?php echo base_url('Inside/addcard') ;?>';
        }else{
          url = '<?php echo base_url('Inside/updatecard') ;?>';
        }

        if (x == "")
        {
          alert("Kolom CARDNO harus diisi");
          return false;
        }
        else if(y=="")
        {
          alert("Kolom QTY harus diisi");
          return false;
        }
        else if (z=="0")
        {
          alert("Pilih NO SIP yang digunakan");
          return false;
        }

        $.ajax({
          url: url,
          type: 'POST',
          data: $('#FormAdd').serialize(),
          dataType: 'json',
          success: function(data) {
            $('#ModalAdd').modal('hide');
            reloadtbl();
          },
          error: function(jqXHR, textStatus, errorThrown) {
            alert('Error processing data');
          }
        })
      }

      $('#divWithData').on('click','.card_edit',function()
      {
        save_method = 'update';
        $('#FormAdd')[0].reset();
        var value = $(this).attr('data');
        $.ajax({
          url: "<?php echo base_url('Inside/editcard/') ;?>"+value,
          type: "GET",
          dataType: "JSON",
          data : value,
          success: function(data){
            $('#cardno').val(data.cardno);
            $('#nosip').val(data.nosip);
            $('#receive').val(data.receive);
            $('#qty').val(data.qty);
            $('#ModalAdd').modal({backdrop: "static"});
            $('.modal-title').text('EDIT CARD');
          },
          error: function(jqXHR, textStatus, errorThrown){
              alert('Error Get Data From Ajax');
          }
        })
      })

      $('#divWithData').on('click','.card_hapus',function()
      {
        var id = $(this).attr('data');
        if(confirm('apakah anda yakin menghapus data ini?')){
          $.ajax({
            url: "<?php echo base_url('Inside/deletecard/') ;?>"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data){
              reloadtbl();
            },
            error: function(jqXHR, textStatus, errorThrown){
                alert('Error Delete Data');
            }
          })
        }
      })

    </script>

    <!-- modal ADD -->
  <div class="modal fade" id="ModalAdd" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Add Keycard</h4>
        </div>
        <div class="modal-body">
          <form id="FormAdd" method="POST" autocomplete="off">
            <div class="modal-body">
              <div class="form-group">
                <label for="cardno">CARDNO:</label>
                <input type="text" class="form-control" id="cardno" name="cardno" placeholder="masukkan card no">
              </div>
              <div class="form-group">
                <label for="nosip">NOSIP:</label>
                <select id="nosip" name="nosip" class="form-control">
                </select>
              </div>
              <div class="form-group">
                <label for="receive">Receive:</label>
                <input type="text" class="form-control" id="receive" name="receive" placeholder="masukkan tanggal terima">
              </div>
              <div class="form-group">
                <label for="qty">Qty:</label>
                <input type="number" class="form-control" id="qty" name="qty" placeholder="masukkan qty awal">
              </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="save()" class="btn btn-primary">SAVE</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </form>
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
