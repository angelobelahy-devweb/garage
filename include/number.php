<?php
    // Formatage du numéro (032 44 321 22)
    // Point de départ(0, 3, 5, 8)
    function formatPhone($num) {
        return substr($num, 0, 3) . ' ' . 
                substr($num, 3, 2) . ' ' . 
                substr($num, 5, 3) . ' ' . 
                substr($num, 8, 2) . ' ' 
                ;
    }