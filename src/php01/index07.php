<?php
function rectangle_area($base,$height)
{
  return $base * $height;
}
function triangle_area($base,$height)
{ 
  return $base * $height *0.5;
}
function trapezoid_area($upperbottom,$bottom,$height)
{
   return ($upperbottom+$bottom) * $height /2;
}


echo rectangle_area(10,15) . "<br/ >";
echo triangle_area(30,20). "<br/ >";
echo trapezoid_area(10,40,50). "<br/ >";

