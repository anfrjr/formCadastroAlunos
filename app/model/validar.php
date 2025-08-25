<?php

//validação somente letras e espaço
function val_letras_esp($str)
{
    if (preg_match('/^[\p{L} ]+$/u', $str)) {
        return true;
    } else {
        return false;
    }
}
//validação letras numeros espaços
function val_letras_num_esp($str)
{
    if (preg_match('/^[\p{L}\p{N} ]+$/u', $str)) {
        return true;
    } else {
        return false;
    }
}
//validação somente letras 
function val_letras($str)
{
    if (preg_match('/^[\p{L}]+$/u', $str)) {
        return true;
    } else {
        return false;
    }
}

//validação letras, numeros, espaço, e os caracteres - e /
function val_let_num_esp_data($str)
{
    if (preg_match('/^[\p{L}\p{N}\/\-\s]+$/u', $str)) {
        return true;
    } else {
        return false;
    }
}

?>