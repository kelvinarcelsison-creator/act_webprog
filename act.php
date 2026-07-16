<?php

$age = (76);


if ($age >= 0 && $age <= 12) {
    echo "You are a Child";

} elseif ($age >= 13 && $age <= 17) {
    echo "You are a Teenager";

} elseif ($age >= 18 && $age <= 59) {
    echo "You are a Adult";

}elseif ($age == 60) {
    echo "You are a Senior Citizen";
    
}else{
    echo "You are invalid age";
}
    
?> 
