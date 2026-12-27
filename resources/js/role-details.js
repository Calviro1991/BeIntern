/**
 * BeIntern - Pesquisa de permissões atribuídas
 */

function normalizeText(value) {
    return value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}

function initializeRoleDetails() {
    document.querySelectorAll('[data-rdp-permissions]').forEach((container) => {
        const search = container.querySelector('[data-rdp-search]');

        if (!search) {
            return;
        }

        const modules = Array.from(
            container.querySelectorAll('[data-rdp-module]')
        );

        const resultCount = container.querySelector('[data-rdp-result-count]');
        const emptyState = container.querySelector('[data-rdp-no-results]');

        const totalPermissions = container.querySelectorAll(
            '[data-rdp-permission]'
        ).length;

        search.addEventListener('input', () => {
            const query = normalizeText(search.value);

            let visiblePermissions = 0;
            let visibleModules = 0;

            modules.forEach((module) => {
                const moduleName = normalizeText(
                    module.dataset.moduleLabel || ''
                );

                const permissions = module.querySelectorAll(
                    '[data-rdp-permission]'
                );

                let moduleCount = 0;

                permissions.forEach((permission) => {
                    const permissionText = normalizeText(
                        permission.textContent || ''
                    );

                    const matches =
                        !query ||
                        moduleName.includes(query) ||
                        permissionText.includes(query);

                    permission.hidden = !matches;

                    if (matches) {
                        moduleCount++;
                        visiblePermissions++;
                    }
                });

                module.hidden = moduleCount === 0;

                if (moduleCount > 0) {
                    visibleModules++;
                }

                const count = module.querySelector('[data-rdp-module-count]');

                if (count) {
                    count.textContent = moduleCount;
                }
            });

            if (resultCount) {
                resultCount.textContent = query
                    ? `${visiblePermissions} de ${totalPermissions} permissões encontradas`
                    : `${totalPermissions} permissões distribuídas por ${visibleModules} módulos`;
            }

            if (emptyState) {
                emptyState.hidden = visiblePermissions > 0;
            }
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeRoleDetails);
} else {
    initializeRoleDetails();
}
