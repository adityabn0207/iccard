<?php
    use \koolreport\widgets\google\LineChart;
?>
<div class="col-xs-12">
  <div class="panel panel-default">
    <div class="panel-body">

      <?php
      LineChart::create(array(
              "dataStore"=>$this->dataStore('iccard'),
              "width"=>"100%",
              "height"=>"500px",
              "columns"=>array(
  				"bulan"=>array(
                      "type"=>"string",
                      "label"=>"Bulan",
                      "emphasis"=>true
                  ),

          "qtygen"=>array(
                      "type"=>"number",
                      "label"=>"QTY",
                      "emphasis"=>true
                  )
              ),
              "options"=>array(
                  "title"=>"ICCARD Expense By Month",
              )
          ));
      ?>

    </div>
  </div>
</div>
