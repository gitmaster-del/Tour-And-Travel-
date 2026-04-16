<?php

$connection = mysqli_connect('localhost','root','','book_db');

if(isset($_POST['send'])){

   session_start();

   $name = $_POST['name'];
   $email = $_POST['email'];
   $phone = $_POST['phone'];
   $address = $_POST['address'];
   $location = $_POST['location'];
   $guests = $_POST['guests'];
   $arrivals = $_POST['arrivals'];
   $leaving = $_POST['leaving'];
   $package = $_POST['package'];   // 👈 NEW LINE

   $request = "INSERT INTO book_form 
   (name, email, phone, address, location, guests, arrivals, leaving, package) 
   VALUES 
   ('$name','$email','$phone','$address','$location','$guests','$arrivals','$leaving','$package')";

   mysqli_query($connection, $request);

   $_SESSION['success_message'] = "Your booking for $package has been submitted successfully.";
   header('location:book.php'); 

}else{
   echo 'something went wrong please try again!';
}


?>