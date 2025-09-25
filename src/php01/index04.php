<?php
$friends = ["太郎","花子","二郎","美咲","健太","彩","陽菜", "翔太"];

shuffle($friends);

$teamsize = 2;

$teams = array_chunk($friends,$teamsize);

foreach($teams as $i => $team) {
    echo "チーム" . ($i + 1) . "：" . implode(", ", $team) . "<br>";
}
?>