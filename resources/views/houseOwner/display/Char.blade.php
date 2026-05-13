
@php

$directory = "../public/room";
$images = glob("$directory/*.{jpg,png,bmp}", GLOB_BRACE);
$i = 1;

foreach ($room as $key) {
	$items[] ="../public/room/$key->img" ;	
}
echo "<br>";
foreach ($images as $key) {
	# code...
	if (in_array($key, $items)) 
	{
	    echo "Got Irix";
	    echo "<br>";
	}else
	{
		
		echo "dếo có";
		echo "<br>";
	}
}
@endphp
<script type="text/javascript">
	
</script>