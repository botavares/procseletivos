<?php

namespace App\Enums;

enum TipoPerguntasEnum: int{
    case    CONVOCACAO              = 1;
    case    CLASSIFICACAO_RESULTADO = 2;
    case    INSCRICAO               = 3;
    case    CONTRATACAO             = 4;
    case    PESSOAS_COM_DEFICIENCIA = 5; 


    public function label(): string{
        return match ($this) {
            self::CONVOCACAO                => 'Convocação',
            self::CLASSIFICACAO_RESULTADO   => 'Classificação e Resultado',
            self::INSCRICAO                 => 'Inscrição',
            self::CONTRATACAO               => 'Contratação',
            self::PESSOAS_COM_DEFICIENCIA   => 'Pessoas com Deficiência',
        };
    }
}

