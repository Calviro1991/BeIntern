<?php

return [

    'Principal' => [
        ['Dashboard', 'bi-speedometer2', 'dashboard', null],
    ],

    'Gestão de estágios' => [
        ['Instituições', 'bi-building', 'institutions.index', 'institutions.view'],
        ['Programas de estágio', 'bi-mortarboard', 'programs.index', 'programs.view'],
        ['Vagas de estágio', 'bi-briefcase', 'vacancies.index', 'vacancies.view'],
        ['Candidaturas', 'bi-file-earmark-person', 'applications.index', 'applications.view'],
        ['Selecção', 'bi-person-check', 'selections.index', 'selections.view'],
        ['Estagiários', 'bi-people', 'interns.index', 'interns.view'],
        ['Contratos', 'bi-file-earmark-text', 'contracts.index', 'contracts.view'],
    ],

    'Acompanhamento' => [
        ['Supervisores', 'bi-person-workspace', 'supervisors.index', 'supervisors.view'],
        ['Assiduidade', 'bi-calendar-check', 'attendance.index', 'attendance.view'],
        ['Actividades', 'bi-list-check', 'activities.index', 'activities.view'],
        ['Avaliações', 'bi-clipboard-check', 'evaluations.index', 'evaluations.view'],
        ['Certificados', 'bi-award', 'certificates.index', 'certificates.view'],
    ],

    'Gestão financeira' => [
        ['Bolsas de estágio', 'bi-wallet2', 'scholarships.index', 'scholarships.view'],
        ['Pagamentos', 'bi-cash-stack', 'payments.index', 'payments.view'],
    ],

    'Análises' => [
        ['Relatórios', 'bi-bar-chart', 'reports.index', 'reports.view'],
        ['Auditoria', 'bi-shield-check', 'audit.index', 'audit.view'],
    ],

    'Administração' => [
        ['Utilizadores', 'bi-person-gear', 'users.index', 'users.view'],
        ['Perfis e permissões', 'bi-shield-lock', 'roles.index', 'roles.view'],
        ['Notificações', 'bi-bell', 'notifications.index', 'notifications.view-own'],
        ['Configurações', 'bi-gear', 'settings.index', 'settings.view'],
    ],

];
