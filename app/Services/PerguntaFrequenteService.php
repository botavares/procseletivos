<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Publica\PerguntasFrequentesModel;

class PerguntaFrequenteService
{
    public function __construct(
        private PerguntasFrequentesModel $perguntasFrequentesModel,
    ) {}

    public function listarTodas(): array
    {
        return $this->perguntasFrequentesModel
            ->orderBy('nm_tipo_pergunta', 'ASC')
            ->orderBy('pk_id_pergunta', 'ASC')
            ->findAll();
    }

    public function listarTipos(): array
    {
        $tipos = [];
        foreach (\App\Enums\TipoPerguntasEnum::cases() as $caso) {
            $tipos[] = [
                'value' => $caso->value,
                'label' => $caso->label(),
            ];
        }

        return $tipos;
    }
}
