<?php
$score=87;
switch($score/10){
    case 10: 
        case 9:
            echo ("수");
            break;
        case 8:
            echo ("우");
            break;
        case 7:
            echo ("미");
            break;
        case 6:
            echo ("양");
            break;
        case 5: case 4: case 3: case 2: case 1: case 0:
            echo ("가");
            break;
        default:
            echo ("점수를 잘못 입력하셨습니다!");
    }

?>