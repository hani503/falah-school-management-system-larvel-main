(function () {
    const sidebar  = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle   = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    if (sidebar && toggle) {
        const openSidebar = function () {
            sidebar.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
            document.body.classList.add('sidebar-open');
            toggle.setAttribute('aria-expanded', 'true');
        };

        const closeSidebar = function () {
            sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
            document.body.classList.remove('sidebar-open');
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', function () {
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });

        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeSidebar();
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) closeSidebar();
        });
    }

    const menuSearch = document.getElementById('menuSearch');
    const menu       = document.getElementById('menu');

    if (menuSearch && menu) {
        menuSearch.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();

            menu.querySelectorAll('.nav-link').forEach(function (link) {
                link.style.display = link.dataset.search.includes(query) ? '' : 'none';
            });

            menu.querySelectorAll('.nav-label').forEach(function (label) {
                let sibling = label.nextElementSibling;
                let visible = false;

                while (sibling && !sibling.classList.contains('nav-label')) {
                    if (sibling.classList.contains('nav-link') && sibling.style.display !== 'none') {
                        visible = true;
                    }
                    sibling = sibling.nextElementSibling;
                }

                label.style.display = visible ? '' : 'none';
            });
        });
    }
})();


document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-group-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const group = btn.nextElementSibling;
      const open = group && group.classList.toggle('open');
      btn.classList.toggle('open', !!open);
      const chev = btn.querySelector('.chev');
      if (chev) chev.className = `bi bi-chevron-${open ? 'down' : 'left'} chev`;
    });
  });
});
