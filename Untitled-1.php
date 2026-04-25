
<?php

$country='egypt';
$price=100;
switch($country){
    case 'egypt':
        $price=$price-20;
        break;
    case 'syria':
        $price=$price-20;
        break;
    case 'ksa':
        $price=$price-15;
        break;
    case 'qatar':
        $price=$price-15;
        break;
    case 'usa':
        $price=$price-10;
        break;
    case 'canada':
        $price=$price-10;
        break;
        
        default :$price=$price-5;
        
}
print'Price ='. $price;

if($country == 'egypt' ||$country == 'syria'){

$price-=20;

}elseif($country == 'ksa'||$country == 'qatar'){
    $price-=15;
}elseif($country == 'usa'||$country == 'canada'){
    $price-=10;
}
else{
    $price-=5;
}
echo'Price ='. $price;