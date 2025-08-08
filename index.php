<?php
require "./bootstrap.php";

// fetch tasks
$tasks = $query->fetchAll("studets");
$post  = $query->fetchAll("posts");

require 'index.view.php';
