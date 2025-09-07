<?php

class DatabaseConnection {

  private $connection;

  public function __construct($host, $username, $password, $database) {
    $this->connection = mysqli($host, $username, $password, $database);
    if(!$this->connection) {
      die('Error: ' . mysqli_connect_error());
    }
  }

  public function query($sql) {
    $result = mysqli_query($this->connection, $sql)

    if(!$result) {
      die('Error: '. mysql_error());
    }
    return $result;
  }

  public function __destruct() {
    mysql_close($this->connection);
  }


}


$db = new DatabaseConnection('localhost', 'root', '', 'mydatabase');
$db->query('SELECT * FROM users');

 ?>
