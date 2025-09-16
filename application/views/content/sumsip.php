<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">
<div class="container col-md-12" >
      <h3>SIP LIST</h3>
      <br>
      <table id="table1" class="table table-hover table-bordered" >
          <thead class="thead-dark">
            <tr>
              <th>No SIP</th>
              <th>Qty SIP</th>
              <th>Tanggal</th>              
              <th>Use For</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody id="divWithData">

          </tbody>
          <tfoot>
            <tr>
              <th>No SIP</th>
              <th>Qty SIP</th>
              <th>Tanggal</th>              
              <th>Use For</th>
              <th>Details</th>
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
    <script src="<?php echo base_url('assets/jquery/number-divider.js');?>"></script>


    <!-- JavaScript-->
    <script type="text/javascript">
      var save_method;
      var t;
      $(document).ready(function(){
        show_data();

        t = $('#table1').DataTable({
          dom: 'lBfrtip',
          buttons: [
            {
              extend: 'print',
              exportOptions: {columns: [0,1,2]}
            },
              {
                extend: 'excel',
                exportOptions: {columns: [0,1,2]}
              }
            ],
          "columnDefs": [{
              "targets": [ 3 ],
              "orderable": false,
              "searchable": false
          }],
          "lengthMenu": [[10, 25, 100, -1], [10, 25, 100, "All"]],
          "displayLength": 10,
          "columnDefs": [{
              "targets": [ 1 ],
              render: $.fn.dataTable.render.number( '.', ',', 0 )
          }]
        });
      });

      function reloadtbl() {
        t.clear();
        show_data();
      }

      function show_data(){
        $.ajax({
               type  : 'ajax',
               url   : '<?php echo base_url('Beranda/listsip');?>',
               async : true,

               dataType : 'json',
               success : function(data){

                 if(data!='')
                 {
                  for(i=0; i<data.length; i++)
                  {
                    var qty = data[i].qtysip
                    t.row.add([
                      data[i].nosip,
                      qty,
                      data[i].tanggal,                      
                      data[i].usefor,
                      "<a href='javascript:;' class='btn btn-info btn-sm sip_details' data='"+data[i].nosip+"'>Details</a>"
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



      function add(){
        save_method = 'add';
        $('#FormAdd')[0].reset();
        $('#ModalAdd').modal({backdrop: "static"});
      }

      function save(){
        var url;
        var x = document.forms["FormAdd"]["id"].value;
        var y = document.forms["FormAdd"]["nama"].value;

        if(save_method == 'add'){
          url = '<?php echo base_url('People/addpeople') ;?>';
        }else{
          url = '<?php echo base_url('People/updatepeople') ;?>';
        }

        if (x == "")
        {
          alert("Kolom ID harus diisi");
          return false;
        } else if(y=="")
        {
          alert("Kolom nama harus diisi");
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

      var w;
      var link;
      $('#divWithData').on('click','.sip_details',function()
      {
        save_method = 'update';
        $('#FormAdd')[0].reset();
        var value = $(this).attr('data');

        $.ajax({
          url: "<?php echo base_url('Beranda/ajaxedit/') ;?>"+value,
          type: "GET",
          dataType: "JSON",
          data : value,
          success: function(data){
            $('#nosip').text(data.isi.nosip);
            $('#type').text(data.isi.type);
            $('#usefor').text(data.isi.usefor);
            $('#qtysip').text(data.isi.qtysip);
            $('#qtysip').divide({delimiter:'.'});
            $('#terima').text(data.isi.terima);
            $('#terima').divide({delimiter:'.'});
            $('#pemakaian').text(data.isi2.pemakaian);
            $('#pemakaian').divide({delimiter:'.'});
            $('#sisa').text(data.isi.terima - data.isi2.pemakaian);
            $('#sisa').divide({delimiter:'.'});
            w = data.isi.nosip;
            link = "<?php echo base_url('Beranda/Filterjfbysip/') ;?>"+ w ;


            $('#ModalAdd').modal({backdrop: "static"});
            $('.modal-title').text('SIP Details');
          },
          error: function(jqXHR, textStatus, errorThrown){
              alert('Error Get Data From Ajax');
          }
        })
      })

      function go() {
        window.location = link;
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
                  <span class="form-control divider">
                      <p id="terima"></p>
                  </span>
                </div>
                <div class="col-sm-6">
                  <label for="pemakaian">Pemakaian:</label>
                  <span class="form-control">
                  <a href='javascript:void(0);' onclick="go()">
                      <p id="pemakaian"></p>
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
