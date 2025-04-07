@php 
$status = str_replace('-', ' ', $status);
$status = str_replace('_', ' ', $status);
$status = ucwords($status);
if($purpose == 'rent' || $status == 'Completed Property')
  echo 'Ready';
else
echo $status;
if(empty($status) && $purpose != 'rent')
echo 'Ready'
@endphp