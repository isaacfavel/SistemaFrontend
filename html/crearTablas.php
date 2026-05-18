
<?php
  $host_name = 'db5020258238.hosting-data.io';
  $database = 'dbs15575572';
  $user_name = 'dbu5416550';
  $password = 'pwebEquipo5';

  $link = new mysqli($host_name, $user_name, $password, $database);

  if ($link->connect_error) {
    die('<p>Error al conectar con servidor MySQL: '. $link->connect_error .'</p>');
  } else {
    echo '<p>Se ha establecido la conexión al servidor MySQL con éxito.</p>';
  }
?>