<?php

class person{

   public $age;
   public $name;
   public $address;
   public function eating(){
      echo 'this person is eating'.'<br>';
   }
   public function sleeping(){
      echo'this person is sleeping'.'<br>';
   }

}

 class student extends person{
      public function study(){
echo 'this student is studying'.'<br>';
      }
   }
   class employee extends person{
      public function work(){
         echo 'this employee is working'.'<br>';
      }
   }


$newPer= new student();
$newPer->age=20;
$newPer->name='ahmed';
$newPer->address='smouha';
$newPer->eating();
$newPer->sleeping(); 
$newPer->study();
echo $newPer->age.'<br>';
echo $newPer->name.'<br>';
echo $newPer->address.'<br>';
echo "hello";
