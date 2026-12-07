<?php

namespace App\Enums;

enum DebtCategory: string
{
    case PersonalDebt = 'Utang Pribadi';
    case Installment = 'Cicilan';
    case Paylater = 'Paylater';
    case Internet = 'Tagihan Internet';
    case Electricity = 'Tagihan Listrik';
    case Education = 'Tagihan Pendidikan';
    case Other = 'Kewajiban Lainnya';
}