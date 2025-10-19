<h1> Nested If </h1> 

 
<?php
/*==================================
      Nested If
==================================*/

 

/* 'Nested If'  ----  'And (&&)' er moto same kaj kore. But 'Nested If' er maddhome  kaj korle control valo hoy, mane holo step by step kaj kore output dekhai.

*/


$username = "abcd";
$password = "123m"; 


//Example for 'And (&&)' operetor use:

if ( $username == "abcd" && $password == "123") {

   echo "hello user";

} else {

   echo "Invalid username / password"; // akhane vul hoyche password but output a dekhachche "Invalid username / password".
}



echo "<br>"; //for break





echo "<br>"; //for break


//Example for 'Nested If' use: ata eassy to use than 'And (&&)'


if ($username == "abcd") {

   if ($password == "123") {

      echo "Hello user";

   } else {

      echo "Invalid Password";
   }

} else {
   echo "Invalid Username";
}

//Note:  'Nested If' use er benifit holo , password vul hole output a 'Invalid Password' dekhabe. R jodi username vul hoy tahole "Invalid Username" dekhabe.
// ata alada alada vul golo output a show kore, jeta And (&&) korena.
?> 