<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">



<div class="container col-md-12" >
      <h3>RECORD DATA</h3>
      <button type="button" class="btn btn-success" onclick="add()" >
        <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>ADD
      </button>
      <br>
      <br>
      <table id="table1" class="table table-hover table-bordered" >
          <thead class="thead-dark">
            <tr>
              <th>NO</th>
              <th>CARD NO</th>
              <th>TANGGAL</th>
              <th>PROJECT</th>
              <th>QTY GEN</th>
              <th>JF</th>
              <th>USEFOR</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody id="divWithData">

          </tbody>
          <tfoot>
            <tr>
              <th>NO</th>
              <th>CARD NO</th>
              <th>TANGGAL</th>
              <th>PROJECT</th>
              <th>QTY GEN</th>
              <th>JF</th>
              <th>USEFOR</th>
              <th>ACTION</th>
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

        $('#tgl').datepicker(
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
                exportOptions: {columns: [0,1,2,3,4,5,6]}
              },
              {
                extend: 'excel',
                exportOptions: {columns: [0,1,2,3,4,5,6]}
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
               url   : '<?php echo base_url('Inside/GetRecordData');?>',
               async : true,

               dataType : 'json',
               success : function(data){

                 if(data!='')
                 {
                  for(i=0; i<data.length; i++)
                  {
                    var str = data[i].jf;
                    var myar = str.split("_");
                    var myvar = myar[6];
                    t.row.add([
                      data[i].no,
                      data[i].cardno,
                      data[i].tgl,
                      data[i].project,
                      data[i].qtygen,
                      myvar,
                      data[i].usefor,
                      "<a href='javascript:;' class='btn btn-info btn-sm glyphicon glyphicon-pencil rec_edit' data='"+data[i].no+"'>Edit</a>"
                      +
                      "<a href='javascript:;' class='btn btn-danger btn-sm glyphicon glyphicon-trash rec_hapus' data='"+data[i].no+"'>Delete</a>"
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
          url: '<?php echo base_url('Inside/dropcardno');?>',
          type: 'AJAX',
          dataType: 'json',
          success: function(data) {
            $('#cardno option').remove();
            $('#cardno').append("<option value='0'>- Select CARD NO -</option>");
            for(i=0; i<data.length; i++)
            {
              $('#cardno').append("<option value='"+data[i].cardno+"'>"+data[i].cardno+"</option>");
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
        var y = document.forms["FormAdd"]["tgl"].value;
        var z = document.forms["FormAdd"]["project"].value;
        var jfv = document.forms["FormAdd"]["jf"].value;

        if(save_method == 'add'){
          url = '<?php echo base_url('Inside/addrec') ;?>';
        }else{
          url = '<?php echo base_url('Inside/updaterec') ;?>';
        }

        if (x == "0")
        {
          alert("Pilih CARD NO yang digunakan");
          return false;
        }
        else if(y=="")
        {
          alert("Kolom Tanggal harus diisi");
          return false;
        }
        else if (z=="")
        {
          alert("Kolom Project harus diisi");
          return false;
        }
        else if (jfv=="")
        {
          document.forms["FormAdd"]["jf"].value = "NOT SET_NOT SET_NOT SET_NOT SET_NOT SET_NOT SET_NOT SET_NOT SET";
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

      $('#divWithData').on('click','.rec_edit',function()
      {
        save_method = 'update';
        $('#FormAdd')[0].reset();
        var value = $(this).attr('data');
        $.ajax({
          url: "<?php echo base_url('Inside/editrec/') ;?>"+value,
          type: "GET",
          dataType: "JSON",
          data : value,
          success: function(data){
            $('#no').val(data.no);
            for(var i=0 ; i< cardno.length ; i++)
            {
              if(cardno.options[i].value == data.cardno)
              {
                cardno.remove(i);
              }
            }
            $('#cardno').append("<option value='"+data.cardno+"'>"+data.cardno+"</option>");
            $('#cardno').val(data.cardno);
            $('#tgl').val(data.tgl);
            $('#project').val(data.project);
            $('#qtygen').val(data.qtygen);
            $('#jf').val(data.jf);
            $('#usefor').val(data.usefor);
            $('#ModalAdd').modal({backdrop: "static"});
            $('.modal-title').text('EDIT RECORD');
          },
          error: function(jqXHR, textStatus, errorThrown){
              alert('Error Get Data From Ajax');
          }
        })
      })

      $('#divWithData').on('click','.rec_hapus',function()
      {
        var id = $(this).attr('data');
        if(confirm('apakah anda yakin menghapus data ini?')){
          $.ajax({
            url: "<?php echo base_url('Inside/deleterec/') ;?>"+id,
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
          <h4 class="modal-title">Add Record</h4>
        </div>
        <div class="modal-body">
          <form id="FormAdd" method="POST" autocomplete="off">
            <div class="modal-body">
              <div class="form-group">
                <label for="cardno">CARDNO:</label>
                <input id="no" name="no" type="hidden">
                <select id="cardno" name="cardno" class="form-control">
                </select>
              </div>
              <div class="form-group">
                <label for="tgl">TANGGAL:</label>
                <input type="text" class="form-control" id="tgl" name="tgl" placeholder="masukkan tanggal Generate">
              </div>
              <div class="form-group">
                <label for="project">Project:</label>
                <input type="text" class="form-control" id="project" name="project" placeholder="masukkan project">
              </div>
              <div class="form-group">
                <label for="qtygen">Qty Generate:</label>
                <input type="number" class="form-control" id="qtygen" name="qtygen" placeholder="masukkan qty Generate">
              </div>
            <div class="form-group">
              <label for="jf">JF:</label>
              <textarea class="form-control" id="jf" name="jf" rows="2"></textarea>
            </div>
            <div class="form-group">
              <label for="usefor">Use For:</label>
              <input type="text" class="form-control" id="usefor" name="usefor" placeholder="masukkan USE FOR">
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
