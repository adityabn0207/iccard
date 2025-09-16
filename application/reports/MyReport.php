<?php
require APPPATH."/libraries/koolreport/autoload.php";
use \koolreport\processes\Group;
use \koolreport\processes\Sort;
use \koolreport\processes\Limit;
class MyReport extends \koolreport\KoolReport
{
    use \koolreport\clients\Bootstrap;

    function settings()
    {
        return array(
            "assets"=>array(
                "path"=>"../../assets",
                "url"=>"assets",
            ),
            "dataSources"=>array(
                "automaker"=>array(
                  "connectionString"=>"mysql:host=localhost;dbname=icccard",
                  "username"=>"root",
                  "password"=>"",
                  "charset"=>"utf8"
                )
            )
        );
    }
    function setup()
    {
        $this->src('automaker')
        ->query("SELECT
          MONTH(tgl) AS bln,
          MONTHNAME(tgl) AS bulan,
          qtygen
          FROM record WHERE YEAR(tgl) = YEAR(CURDATE())")
        ->pipe(new Group(array(
            "by"=>"bulan",
            "sum"=>"qtygen"
        )))
        ->pipe(new Sort(array(
            "bln"=>"asc"
        )))
        ->pipe($this->dataStore('iccard'));
    }
}
