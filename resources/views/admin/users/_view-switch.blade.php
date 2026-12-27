@php
    $viewMode = request('view') === 'cards'
        ? 'cards'
        : 'table';

    $query = array_merge(
        request()->only([
            'search',
            'department_id',
            'status',
        ]),
        ['page' => $users->currentPage()]
    );
@endphp

<div class="btn-group btn-group-sm"
     role="group"
     aria-label="Modo de visualização">

    <a href="{{ route('users.index', array_merge($query, ['view' => 'table'])) }}"
       @class([
           'btn',
           'btn-outline-secondary',
           'active' => $viewMode === 'table'
       ])
       @if ($viewMode === 'table') aria-current="true" @endif
       title="Visualizar em tabela">

        <i class="bi bi-list-ul me-1"></i>

        Tabela

    </a>

    <a href="{{ route('users.index', array_merge($query, ['view' => 'cards'])) }}"
       @class([
           'btn',
           'btn-outline-secondary',
           'active' => $viewMode === 'cards'
       ])
       @if ($viewMode === 'cards') aria-current="true" @endif
       title="Visualizar em cartões">

        <i class="bi bi-grid-3x3-gap me-1"></i>

        Cartões

    </a>

</div>
