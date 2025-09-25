<?php
function getSquareArea($base, $height)
{
    return $base * $height;
}
function getTriangleArea($base, $height)
{
    return $base * $height * 0.5;
}
function getTrapezoidArea($upperbase, $lowerbase, $height)
{
    return ($upperbase + $lowerbase) * $height * 0.5;
}

echo getSquareArea(5, 5) . "\n";
echo getTriangleArea(7 ,8) . "\n";
echo getTrapezoidArea(4, 5, 4);
?>