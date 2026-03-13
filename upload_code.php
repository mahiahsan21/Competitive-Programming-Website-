<?php
if(isset($_FILES['code_file'])){
  $t=time();
  $target="uploads/$t-".basename($_FILES['code_file']['name']);
  move_uploaded_file($_FILES['code_file']['tmp_name'], $target);
  echo "Uploaded to $target";
}