<?php

require_once __DIR__ . '/layout.php';

function generateRedSquares(int $n): string
{
    $size = 80;
    $margin = 10;
    $perRow = 5;
    $containerWidth = ($size + $margin * 2) * $perRow;

    $html = "<div class='shapes-container shapes-container--black'>";
    $html .= "<div style='
        display:flex;
        flex-wrap:wrap;
        width:{$containerWidth}px;
        box-sizing:border-box;
    '>";

    for ($i = 0; $i < $n; $i++) {
        $html .= "<div style='
            width:{$size}px;
            height:{$size}px;
            background-color:#971d1d;
            margin:{$margin}px;
            flex: 0 0 {$size}px;
        '></div>";
    }

    $html .= "</div>";
    $html .= "</div>";
    return $html;
}

$n = 12;
$squares = generateRedSquares($n);

$content = $squares . '
    <div class="circles-func">generateRedSquares(' . $n . ')</div>
    <div class="circles-counter"> Квадратів: ' . $n . '</div>
    <p class="circles-info">5 квадратів у рядку</p>';

renderVariantLayout($content, 'Завдання 6.2', 'task7-circles-body');