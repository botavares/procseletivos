<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class UsuarioModel extends Model{
    protected $DBGroup          = 'default';
    protected $table            = 'tb_users';
    protected $primaryKey       = 'pk_id_user';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['fk_id_secretaria','ds_nome_user','ds_nick_user','ds_perfil_user','ds_email_user','ds_senha_user','ds_status_user','ds_administrador','fl_super_admin'];
    
    // Validation
    protected $validationRules      = [
        'fk_id_secretaria'                 =>'required',
        'ds_nome_user'                  =>'required',
        'ds_nick_user'                  =>'required',
        'ds_perfil_user'                =>'required',
        'ds_email_user'                 =>'required|valid_email',
        'ds_senha_user'                 =>'required|min_length[6]|matches[ds_confirma_senha]',
        'ds_status_user'                =>'required',
        'ds_administrador'              =>'required',
        'ds_confirma_senha'             =>'required|matches[ds_senha_user]'
    ];
    


    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [
        'hashPassword'
    ];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [
        'hashPassword'
    ];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function hashPassword($password){
        if (! empty($password['data']['ds_senha_user'])) {
            $password['data']['ds_senha_user'] = password_hash($password['data']['ds_senha_user'], PASSWORD_DEFAULT);
        }
        return $password;
    }

    /**
     * Retorna as regras de validação para o modo informado.
     *
     * @param string $modo 'insert' ou 'update'
     * @param object|null $usuarioAtual Dados atuais do usuário no modo update
     * @return array<string, mixed>
     */
    public function regrasValidacao(string $modo, ?object $usuarioAtual = null): array
    {
        $regras = [
            'fk_id_secretaria' => 'required|integer',
            'ds_nome_user'      => 'required|max_length[255]',
            'ds_nick_user'      => 'required|max_length[255]',
            'ds_perfil_user'    => 'required|in_list[0,1]',
            'ds_email_user'     => 'required|valid_email|max_length[255]',
            'ds_status_user'    => 'required|in_list[0,1]',
            'ds_administrador'  => 'required|in_list[0,1]',
        ];

        if ($modo === 'insert') {
            $regras['ds_senha_user'] = 'required|min_length[6]';
        } else {
            $regras['ds_senha_user'] = 'permit_empty|min_length[6]';
        }

        return $regras;
    }

    public function checkPassword($user,$password){
        $buscarUsuario = $this->where('ds_nick_user', $user)->first();
        if(is_null($buscarUsuario)){
            return false;
        }
        
        if(!password_verify($password, $buscarUsuario->ds_senha_user)){
            return false;
        }
        return $buscarUsuario;
    }
    public function atualizarSenha($id, $senhaNova){
        $this->skipValidation(true);
        return $this->update($id, [
            'ds_senha_user' => password_hash($senhaNova, PASSWORD_DEFAULT)
        ]);
    }

    


}
