<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">
<div class="container col-md-12" >
      <h3>SIP DATA</h3>
      <button type="button" class="btn btn-success" onclick="add()" >
        <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>ADD
      </button>
      <br>
      <br>
      <table id="table1" class="table table-hover table-bordered" >
          <thead class="thead-dark">
            <tr>
              <th>No SIP</th>
              <th>TYPE</th>
              <th>Qty SIP</th>
              <th>USE FOR</th>
              <th>Qty AWAL</th>
              <th>Tahun</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="divWithData">

          </tbody>
          <tfoot>
            <tr>
              <th>No SIP</th>
              <th>TYPE</th>
              <th>Qty SIP</th>
              <th>USE FOR</th>
              <th>Qty AWAL</th>
              <th>Tahun</th>
              <th>Action</th>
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

        t = $('#table1').DataTable({
          dom: 'lBfrtip',
          buttons: [
              {
                extend: 'print',
                exportOptions: {columns: [0,1,2,3,4]}
              },
              {
                extend: 'excel',
                exportOptions: {columns: [0,1,2,3,4]}
              },
              'colvis'
            ],
          "columnDefs": [{
              "targets": [ -1 ],
              "orderable": false,
              "searchable": false
          }],
          "lengthMenu": [[10, 25, 100, -1], [10, 25, 100, "All"]],
          "displayLength": 10,
        });
      });

      function reloadtbl() {
        t.clear();
        show_data();
      }

      function show_data(){
        $.ajax({
               type  : 'ajax',
               url   : '<?php echo base_url('Inside/GetSipData');?>',
               async : true,

               dataType : 'json',
               success : function(data){

                 if(data!='')
                 {
                  for(i=0; i<data.length; i++)
                  {
                    t.row.add([
                      data[i].nosip,
                      data[i].type,
                      data[i].qtysip,
                      data[i].usefor,
                      data[i].qtyawal,
                      data[i].tahun,
                      "<a href='javascript:;' class='btn btn-info btn-sm glyphicon glyphicon-pencil sip_edit' data='"+data[i].nosip+"'>Edit</a>"
                      +
                      "<a href='javascript:;' class='btn btn-danger btn-sm glyphicon glyphicon-trash sip_hapus' data='"+data[i].nosip+"'>Delete</a>"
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
        var x = document.forms["FormAdd"]["nosip"].value;
        var y = document.forms["FormAdd"]["type"].value;

        if(save_method == 'add'){
          url = '<?php echo base_url('Inside/addsip') ;?>';
        }else{
          url = '<?php echo base_url('Inside/updatesip') ;?>';
        }

        if (x == "")
        {
          alert("Kolom NOSIP harus diisi");
          return false;
        }
        else if(y=="")
        {
          alert("Kolom TYPE harus diisi");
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

      $('#divWithData').on('click','.sip_edit',function()
      {
        save_method = 'update';
        $('#FormAdd')[0].reset();
        var value = $(this).attr('data');

        $.ajax({
          url: "<?php echo base_url('Inside/sipedit/') ;?>"+value,
          type: "GET",
          dataType: "JSON",
          data : value,
          success: function(data){
            $('#nosip').val(data.nosip);
            $('#type').val(data.type);
            $('#qtysip').val(data.qtysip);
            $('#usefor').val(data.usefor);
            $('#qtyawal').val(data.qtyawal);
            $('#tahun').val(data.tahun);

            $('#ModalAdd').modal({backdrop: "static"});
            $('.modal-title').text('EDIT SIP');
          },
          error: function(jqXHR, textStatus, errorThrown){
              alert('Error Get Data From Ajax');
          }
        })
      })

      $('#divWithData').on('click','.sip_hapus',function()
      {
        var id = $(this).attr('data');
        if(confirm('apakah anda yakin menghapus data ini?')){
          $.ajax({
            url: "<?php echo base_url('Inside/deletesip/') ;?>"+id,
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
          <h4 class="modal-title">Add SIP</h4>
        </div>
        <div class="modal-body">
          <form id="FormAdd" method="POST" autocomplete="off">
            <div class="modal-body">
              <div class="form-group">
                <label for="nosip">NOSIP:</label>
                <input type="text" class="form-control" id="nosip" name="nosip" placeholder="masukkan no sip" required>
              </div>
              <div class="form-group">
                <label for="type">TYPE:</label>
                <input type="text" class="form-control" id="type" name="type" placeholder="masukkan type" required>
              </div>
              <div class="form-group">
                <label for="qtysip">Qty SIP:</label>
                <input type="number" class="form-control" id="qtysip" name="qtysip" placeholder="masukkan qty sip">
              </div>
              <div class="form-group">
                <label for="usefor">USE FOR:</label>
                <input type="text" class="form-control" id="usefor" name="usefor" placeholder="masukkan use for">
              </div>
              <div class="form-group">
                <label for="qtyawal">Qty AWAL:</label>
                <input type="number" class="form-control" id="qtyawal" name="qtyawal" placeholder="masukkan qty awal">
              </div>
              <div class="form-group">
                <label for="tahun">TAHUN:</label>
                <input type="number" class="form-control" id="tahun" name="tahun" placeholder="masukkan tahun SIP">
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
