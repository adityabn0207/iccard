<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">
<div class="container col-md-12" >
      <h3>Data Kirim OF</h3>
      <br>
      <table id="table1" class="table table-hover table-bordered" >
          <thead class="thead-dark">
            <tr>
              <th>PRODUCT</th>
              <th>TGL KIRIM</th>
            </tr>
          </thead>
          <tbody id="divWithData">

          </tbody>
          <tfoot>
            <tr>
              <th>PRODUCT</th>
              <th>TGL KIRIM</th>
            </tr>
          </tfoot>
      </table>
    </div>

    <!-- JS link -->
    <script src="<?php echo base_url('assets/jquery/jquery-3.3.1.min.js');?>"></script>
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
        show_data();

        // Setup - add a text input to each header cell
        var r = $('#table1 tfoot tr');
        r.find('th').each(function()
        {
          var title = $(this).text();
          $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
        });
        $('#table1 thead').append(r);

        t = $('#table1').DataTable({
          dom: 'lBfrtip',
          buttons: [
            {
              extend: 'print',
              exportOptions: {columns: [0,1]}
            },
              {
                extend: 'excel',
                exportOptions: {columns: [0,1]}
              }
            ],
          "lengthMenu": [[10, 25, 100, -1], [10, 25, 100, "All"]],
          "displayLength": 10,
        });

        t.columns().eq( 0 ).each( function ( colIdx )
        {
            $( 'input', t.column( colIdx ).header() ).on( 'keyup change', function () {
                t
                    .column( colIdx )
                    .search( this.value )
                    .draw();
            });
        });


});



      function reloadtbl() {
        t.clear();
        show_data();
      }

      function show_data(){
        $.ajax({
               type  : 'ajax',
               url   : '<?php echo base_url('Beranda/listof');?>',
               async : true,

               dataType : 'json',
               success : function(data){

                 if(data!='')
                 {
                  for(i=0; i<data.length; i++)
                  {
                    t.row.add([
                      data[i].product,
                      data[i].tgl_pengiriman_of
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
    </script>

    <!-- modal ADD -->
  <div class="modal fade" id="ModalAdd" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Add People</h4>
        </div>
        <div class="modal-body">
          <form id="FormAdd" method="POST" autocomplete="off">
            <div class="modal-body">
              <div class="row">
                <div class="col-sm-6">
                  <label for="nosip">NOSIP:</label>
                  <span class="form-control">
                      <p id="nosip"></p>
                  </span>
                </div>
                <div class="col-sm-3">
                  <label for="type">Type:</label>
                  <span class="form-control">
                      <p id="type"></p>
                  </span>
                </div>
                <div class="col-sm-3">
                  <label for="usefor">USE FOR:</label>
                  <span class="form-control">
                      <p id="usefor"></p>
                  </span>
                </div>
                <div class="col-sm-6">
                  <label for="qtysip">QTY SIP:</label>
                  <span class="form-control">
                      <p id="qtysip"></p>
                  </span>
                </div>
                <div class="col-sm-6">
                  <label for="terima">Terima:</label>
                  <span class="form-control">
                      <p id="terima"></p>
                  </span>
                </div>
                <div class="col-sm-6">
                  <label for="pemakaian">Pemakaian:</label>
                  <span class="form-control">
                  <a href='javascript:void(0);' onclick="go()">
                      <p id="pemakaian"></p>
                      <p id="z"></p>
                  </a>
                  </span>
                </div>
                <div class="col-sm-6">
                  <label for="sisa">Sisa:</label>
                  <span class="form-control">
                      <p id="sisa"></p>
                  </span>
                </div>
              </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="go()" class="btn btn-primary">Details Pemakaian JF</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </form>
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
