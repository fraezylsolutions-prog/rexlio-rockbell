<?php
/* Boots the application for a CLI probe call.
   SERVER_NAME and REQUEST_URI satisfy the vendor's activation check, which
   compares the install against $_SERVER and die()s when it cannot evaluate.
   They live here rather than in cli.php because this install sits in a folder
   and the shipped default is a docroot. */
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/rexlio/index.php';
require __DIR__ . '/../cli.php';
