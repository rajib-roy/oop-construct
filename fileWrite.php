<?php

 class FileWrite {

  private $resource;


  function __construct() {
    $this->resource = fopen('example.txt', 'w');
  }

  function write($text) {
    fwrite($this->resource, $text);
  }

  function __destruct() {
    fclose($this->resource);
  }



 }

$rajib = new FileWrite();
$rajib->write('Hello world');

 ?>

