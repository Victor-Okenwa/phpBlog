<?php
class connectionClass extends mysqli {

    private $host="localhost", $username="root", $password = "", $dbname = "blog_tut";
    public $con;

    function __construct() {
        $this->con = $this->connect($this->host, $this->username, $this->password, $this->dbname);

    }
}
?>