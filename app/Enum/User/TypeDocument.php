<?php

namespace App\Enum\User;

enum TypeDocument : string
{
    case DNI = 'dni';
    case CE = 'Carnet de Extranjeria';
    case PASSPORT = "Pasaporte";
}
