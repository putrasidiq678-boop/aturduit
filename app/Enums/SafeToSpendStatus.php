<?php

namespace App\Enums;

enum SafeToSpendStatus: string
{
    case Safe = 'Aman';
    case Warning = 'Perlu Diperhatikan';
    case Exceeded = 'Melebihi Anggaran';
}