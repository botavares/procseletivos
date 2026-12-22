<?php

declare(strict_types=1);

namespace App\Enums\Admin;

enum TiposDocumentosEnum: int
{
    case EDITAL_ABERTURA    = 1;
    case RETIFICACAO        = 2;
    case RESULTADO_PARCIAL  = 3;
    case HOMOLOGACAO        = 4;
    case EDITAL_CONVOCACAO  = 5;
    case COMUNICADO         = 6;
    case REPUBLICACAO       = 7;

    public function label(): string
    {
        return match ($this) {
            self::EDITAL_ABERTURA   => 'Edital de Abertura',
            self::RETIFICACAO       => 'Retificação',
            self::RESULTADO_PARCIAL => 'Resultado Parcial',
            self::HOMOLOGACAO       => 'Homologação',
            self::EDITAL_CONVOCACAO => 'Edital de Convocação',
            self::COMUNICADO        => 'Comunicado',
            self::REPUBLICACAO      => 'Republicação Consolidada',
        };
    }

    /**
     * Retorna a permissão de usuário necessária para manipular este tipo de documento.
     */
    public function permissao(): ServicosUsuariosEnum
    {
        return match ($this) {
            self::EDITAL_ABERTURA   => ServicosUsuariosEnum::DOCUMENTOS_ABERTURA,
            self::RETIFICACAO       => ServicosUsuariosEnum::DOCUMENTOS_RETIFICAR,
            self::RESULTADO_PARCIAL => ServicosUsuariosEnum::DOCUMENTOS_RESULTADO_PARCIAL,
            self::HOMOLOGACAO       => ServicosUsuariosEnum::DOCUMENTOS_HOMOLOGACAO,
            self::EDITAL_CONVOCACAO => ServicosUsuariosEnum::DOCUMENTOS_CONVOCAR,
            self::COMUNICADO        => ServicosUsuariosEnum::DOCUMENTOS_COMUNICADO,
            self::REPUBLICACAO      => ServicosUsuariosEnum::DOCUMENTOS_REPUBLICACAO,
        };
    }
}
