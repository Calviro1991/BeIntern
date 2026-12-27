<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Catálogo institucional de permissões
    |--------------------------------------------------------------------------
    */

    'modules' => [

        'dashboard' => [
            'label' => 'Painel de Controlo',
            'icon' => 'bi-speedometer2',
            'permissions' => [
                'view' => 'Consultar painel de controlo',
                'view-global' => 'Consultar indicadores nacionais',
            ],
        ],

        'users' => [
            'label' => 'Utilizadores',
            'icon' => 'bi-people',
            'permissions' => [
                'view' => 'Consultar utilizadores',
                'create' => 'Registar utilizadores',
                'update' => 'Actualizar utilizadores',
                'delete' => 'Eliminar utilizadores',
                'activate' => 'Activar utilizadores',
                'deactivate' => 'Desactivar utilizadores',
                'assign-roles' => 'Atribuir perfis de acesso',
            ],
        ],

        'roles' => [
            'label' => 'Perfis de acesso',
            'icon' => 'bi-shield-lock',
            'permissions' => [
                'view' => 'Consultar perfis',
                'create' => 'Criar perfis',
                'update' => 'Actualizar perfis',
                'delete' => 'Eliminar perfis',
                'assign-permissions' => 'Atribuir permissões',
            ],
        ],

        'permissions' => [
            'label' => 'Permissões',
            'icon' => 'bi-key',
            'permissions' => [
                'view' => 'Consultar permissões',
            ],
        ],

        'departments' => [
            'label' => 'Departamentos',
            'icon' => 'bi-diagram-3',
            'permissions' => [
                'view' => 'Consultar departamentos',
                'create' => 'Registar departamentos',
                'update' => 'Actualizar departamentos',
                'delete' => 'Eliminar departamentos',
                'activate' => 'Activar departamentos',
                'deactivate' => 'Desactivar departamentos',
            ],
        ],

        'institutions' => [
            'label' => 'Instituições de ensino',
            'icon' => 'bi-mortarboard',
            'permissions' => [
                'view' => 'Consultar instituições autorizadas',
                'manage' => 'Gerir instituições de ensino',
            ],
        ],

        'agreements' => [
            'label' => 'Convénios',
            'icon' => 'bi-file-earmark-text',
            'permissions' => [
                'view-unit' => 'Consultar convénios da unidade',
                'manage-unit' => 'Gerir convénios da unidade',
                'manage-national' => 'Gerir convénios a nível nacional',
            ],
        ],

        'vacancies' => [
            'label' => 'Vagas de estágio',
            'icon' => 'bi-briefcase',
            'permissions' => [
                'view-unit' => 'Consultar vagas da unidade',
                'manage-unit' => 'Gerir pedidos de vagas da unidade',
                'view-national' => 'Consultar vagas nacionais',
                'approve' => 'Aprovar pedidos de vagas',
            ],
        ],

        'applications' => [
            'label' => 'Recrutamento e selecção',
            'icon' => 'bi-person-lines-fill',
            'permissions' => [
                'manage-unit' => 'Gerir candidaturas e selecção da unidade',
                'view-national' => 'Acompanhar candidaturas nacionais',
            ],
        ],

        'interns' => [
            'label' => 'Estagiários',
            'icon' => 'bi-person-badge',
            'permissions' => [
                'view-own' => 'Consultar o próprio processo',
                'view-assigned' => 'Consultar estagiários atribuídos',
                'manage-unit' => 'Gerir estagiários da unidade',
                'view-national' => 'Consultar estagiários nacionais',
            ],
        ],

        'contracts' => [
            'label' => 'Contratos',
            'icon' => 'bi-file-earmark-check',
            'permissions' => [
                'view-own' => 'Consultar o próprio contrato',
                'manage-unit' => 'Gerir contratos da unidade',
                'view-national' => 'Consultar contratos nacionais',
            ],
        ],

        'activities' => [
            'label' => 'Actividades de estágio',
            'icon' => 'bi-list-check',
            'permissions' => [
                'view-own' => 'Consultar actividades próprias',
                'create-own' => 'Registar actividades próprias',
                'view-assigned' => 'Consultar actividades atribuídas',
                'view-unit' => 'Consultar actividades da unidade',
                'view-national' => 'Consultar actividades nacionais',
            ],
        ],

        'reports' => [
            'label' => 'Relatórios de estágio',
            'icon' => 'bi-file-earmark-bar-graph',
            'permissions' => [
                'view-own' => 'Consultar relatórios próprios',
                'submit-own' => 'Submeter relatórios próprios',
                'view-assigned' => 'Consultar relatórios atribuídos',
                'validate-assigned' => 'Validar relatórios atribuídos',
                'view-unit' => 'Consultar relatórios da unidade',
                'view-national' => 'Consultar relatórios nacionais',
                'view-for-payment' => 'Consultar relatórios para processamento financeiro',
            ],
        ],

        'attendance' => [
            'label' => 'Assiduidade',
            'icon' => 'bi-calendar-check',
            'permissions' => [
                'view-own' => 'Consultar assiduidade própria',
                'view-assigned' => 'Consultar assiduidade atribuída',
                'manage-unit' => 'Gerir assiduidade da unidade',
            ],
        ],

        'missions' => [
            'label' => 'Missões de serviço',
            'icon' => 'bi-geo-alt',
            'permissions' => [
                'view-own' => 'Consultar missões próprias',
                'propose-assigned' => 'Propor missões de estagiários atribuídos',
                'authorize-unit' => 'Autorizar missões da unidade',
                'authorize-national' => 'Autorizar missões nacionais',
                'view-for-payment' => 'Consultar missões para pagamento',
            ],
        ],

        'payments' => [
            'label' => 'Subsídios e pagamentos',
            'icon' => 'bi-cash-stack',
            'permissions' => [
                'view-own' => 'Consultar valores próprios',
                'view-unit' => 'Consultar valores da unidade',
                'view-national' => 'Consultar valores a nível nacional',
                'process' => 'Processar pagamentos',
            ],
        ],

        'evaluations' => [
            'label' => 'Avaliações',
            'icon' => 'bi-clipboard-check',
            'permissions' => [
                'view-own' => 'Consultar avaliações próprias autorizadas',
                'manage-assigned' => 'Gerir avaliações atribuídas',
            ],
        ],

        'certificates' => [
            'label' => 'Certificados',
            'icon' => 'bi-award',
            'permissions' => [
                'view-own' => 'Consultar certificado próprio',
                'issue-authorized' => 'Emitir certificados mediante autorização',
                'view-national' => 'Consultar certificados nacionais',
            ],
        ],

        'community' => [
            'label' => 'Comunidade de estagiários',
            'icon' => 'bi-chat-dots',
            'permissions' => [
                'participate' => 'Participar em espaços autorizados',
                'moderate-assigned' => 'Moderar espaços atribuídos',
            ],
        ],

        'audit' => [
            'label' => 'Auditoria',
            'icon' => 'bi-journal-text',
            'permissions' => [
                'view' => 'Consultar registos de auditoria',
            ],
        ],

        'settings' => [
            'label' => 'Configurações',
            'icon' => 'bi-gear',
            'permissions' => [
                'view' => 'Consultar configurações técnicas',
                'update' => 'Actualizar configurações técnicas',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Perfis institucionais
    |--------------------------------------------------------------------------
    */

    'roles' => [

        'super-admin' => [
            'label' => 'Super-Administrador',
            'description' => 'Administração técnica e controlo de acessos.',
            'permissions' => [
                'dashboard.view',
                'users.*',
                'roles.*',
                'permissions.view',
                'departments.*',
                'audit.view',
                'settings.*',
            ],
        ],

        'admin' => [
            'label' => 'Administrador técnico',
            'description' => 'Consulta administrativa e suporte técnico.',
            'permissions' => [
                'dashboard.view',
                'users.view',
            ],
        ],

        'intern' => [
            'label' => 'Estagiário',
            'description' => 'Acesso ao seu próprio processo de estágio.',
            'permissions' => [
                'dashboard.view',
                'interns.view-own',
                'contracts.view-own',
                'activities.view-own',
                'activities.create-own',
                'reports.view-own',
                'reports.submit-own',
                'attendance.view-own',
                'missions.view-own',
                'payments.view-own',
                'community.participate',
            ],
        ],

        'supervisor' => [
            'label' => 'Supervisor',
            'description' => 'Acompanhamento dos estagiários atribuídos, sem acesso financeiro.',
            'permissions' => [
                'dashboard.view',
                'interns.view-assigned',
                'activities.view-assigned',
                'reports.view-assigned',
                'reports.validate-assigned',
                'attendance.view-assigned',
                'missions.propose-assigned',
            ],
        ],

        'department-manager' => [
            'label' => 'Gestão departamental',
            'description' => 'Gestão dos estágios da respectiva unidade orgânica.',
            'permissions' => [
                'dashboard.view',
                'vacancies.view-unit',
                'vacancies.manage-unit',
                'applications.manage-unit',
                'interns.manage-unit',
                'contracts.manage-unit',
                'activities.view-unit',
                'reports.view-unit',
                'attendance.manage-unit',
                'missions.authorize-unit',
                'payments.view-unit',
            ],
        ],

        'national-manager' => [
            'label' => 'Gestão nacional',
            'description' => 'Coordenação, supervisão e acompanhamento nacional.',
            'permissions' => [
                'dashboard.view',
                'dashboard.view-global',
                'vacancies.view-national',
                'applications.view-national',
                'interns.view-national',
                'contracts.view-national',
                'activities.view-national',
                'reports.view-national',
                'missions.authorize-national',
                'payments.view-national',
            ],
        ],

        'finance' => [
            'label' => 'Finanças',
            'description' => 'Processamento financeiro, sem aprovação pedagógica.',
            'permissions' => [
                'dashboard.view',
                'reports.view-for-payment',
                'missions.view-for-payment',
                'payments.view-national',
                'payments.process',
            ],
        ],

        'collaborator' => [
            'label' => 'Colaborador',
            'description' => 'Perfil básico enquanto aguarda enquadramento funcional.',
            'permissions' => [
                'dashboard.view',
            ],
        ],
    ],

    'pending_roles' => [
        'university',
        'moderator',
        'auditor',
    ],

];
