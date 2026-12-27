/**
 * BeIntern - Configurador de Perfis e Permissões
 */

function normalizeText(value) {
    return value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}

function initializePermissions() {
    document.querySelectorAll('[data-rf-builder]').forEach((root) => {

        const modules = Array.from(
            root.querySelectorAll('[data-rf-module]')
        );

        const checkboxes = Array.from(
            root.querySelectorAll('[data-rf-checkbox]')
        );

        const search = root.querySelector('[data-rf-search]');
        const selectedOnly = root.querySelector('[data-rf-selected-only]');
        const empty = root.querySelector('[data-rf-empty]');
        const filterHint = root.querySelector('[data-rf-filter-hint]');

        let previousOpenStates = null;

        function getSelected() {
            return checkboxes.filter(checkbox => checkbox.checked);
        }

        function filtersActive() {
            return Boolean(
                normalizeText(search.value) || selectedOnly.checked
            );
        }

        function updateCounters() {

            const selected = getSelected();
            let selectedModules = 0;

            modules.forEach(module => {

                const items = Array.from(
                    module.querySelectorAll('[data-rf-checkbox]')
                );

                const count = items.filter(item => item.checked).length;

                if (count > 0) {
                    selectedModules++;
                }

                module.classList.toggle('has-selection', count > 0);

                module.querySelector('[data-rf-module-count]')
                    .textContent = `${count} / ${items.length}`;

                const toggle = module.querySelector('[data-rf-module-toggle]');

                toggle.checked = items.length > 0 && count === items.length;
                toggle.indeterminate = count > 0 && count < items.length;
                toggle.disabled = filtersActive() || items.length === 0;
            });

            root.querySelector('[data-rf-selected]').textContent =
                selected.length;

            root.querySelector('[data-rf-modules-selected]').textContent =
                selectedModules;

            root.querySelector('[data-rf-progress]').value =
                selected.length;

            updateDependencies(selected);
        }

        function updateDependencies(selected) {

            const names = new Set(
                selected.map(item => item.dataset.permissionName)
            );

            const missing = [];

            ['users', 'roles'].forEach(module => {

                const hasManagement = [...names].some(
                    name => name.startsWith(`${module}.`) &&
                        name !== `${module}.view`
                );

                if (hasManagement && !names.has(`${module}.view`)) {
                    missing.push(`${module}.view`);
                }
            });

            const warning = root.querySelector('[data-rf-dependency-warning]');

            warning.hidden = missing.length === 0;

            warning.textContent = missing.length > 0
                ? `Dependências por rever: ${missing.join(', ')}.`
                : '';
        }

        function applyFilters() {

            const query = normalizeText(search.value);
            const active = filtersActive();

            if (active && previousOpenStates === null) {

                previousOpenStates = new Map(
                    modules.map(module => [module, module.open])
                );
            }

            let visiblePermissions = 0;

            modules.forEach(module => {

                const moduleName = normalizeText(
                    module.dataset.moduleLabel || ''
                );

                let matches = 0;

                module.querySelectorAll('[data-rf-permission]')
                    .forEach(permission => {

                        const checkbox = permission.querySelector(
                            '[data-rf-checkbox]'
                        );

                        const text = normalizeText(
                            permission.textContent || ''
                        );

                        const matchesSearch =
                            !query ||
                            moduleName.includes(query) ||
                            text.includes(query);

                        const matchesSelection =
                            !selectedOnly.checked || checkbox.checked;

                        const visible = matchesSearch && matchesSelection;

                        permission.hidden = !visible;

                        if (visible) {
                            matches++;
                            visiblePermissions++;
                        }
                    });

                module.hidden = matches === 0;

                if (active && matches > 0) {
                    module.open = true;
                } else if (!active && previousOpenStates) {
                    module.open = previousOpenStates.get(module);
                }
            });

            if (!active) {
                previousOpenStates = null;
            }

            empty.hidden = visiblePermissions > 0;
            filterHint.hidden = !active;

            updateCounters();
        }

        // Selecção individual.

        checkboxes.forEach(checkbox => {

            checkbox.addEventListener('change', () => {

                if (selectedOnly.checked) {
                    applyFilters();
                } else {
                    updateCounters();
                }
            });
        });

        // Selecção colectiva por módulo.
        // Bloqueada enquanto existem filtros activos.

        modules.forEach(module => {

            const toggle = module.querySelector('[data-rf-module-toggle]');

            toggle.addEventListener('change', () => {

                if (filtersActive()) {
                    updateCounters();
                    return;
                }

                module.querySelectorAll('[data-rf-checkbox]')
                    .forEach(checkbox => {
                        checkbox.checked = toggle.checked;
                    });

                updateCounters();
            });
        });

        search.addEventListener('input', applyFilters);
        selectedOnly.addEventListener('change', applyFilters);

        // Expandir e recolher módulos visíveis.

        root.querySelector('[data-rf-expand]')
            .addEventListener('click', () => {
                modules.filter(module => !module.hidden)
                    .forEach(module => module.open = true);
            });

        root.querySelector('[data-rf-collapse]')
            .addEventListener('click', () => {
                modules.filter(module => !module.hidden)
                    .forEach(module => module.open = false);
            });

        // Gerar identificador técnico mediante pedido.

        root.querySelector('[data-rf-generate-slug]')
            .addEventListener('click', () => {

                const name = root.querySelector('#display_name');
                const identifier = root.querySelector('#name');

                identifier.value = normalizeText(name.value)
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '')
                    .slice(0, 100)
                    .replace(/-+$/g, '');

                identifier.focus();
            });

        updateCounters();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePermissions);
} else {
    initializePermissions();
}
