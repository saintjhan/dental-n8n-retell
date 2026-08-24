<style>
    /* Flat, neutral content area — not a gradient wash */
    .fi-body {
        background: #f9fafb !important;
    }

    .fi-main-ctn {
        background: transparent !important;
    }

    /* Give the sidebar a real boundary: white bg, subtle border, soft shadow */
    .fi-sidebar {
        background: #ffffff !important;
        border-right: 1px solid #e5e7eb !important;
        box-shadow: 1px 0 3px rgba(15, 23, 42, 0.03) !important;
    }

    /* Give the topbar a matching clean boundary */
    .fi-topbar nav {
        background: #ffffff !important;
        border-bottom: 1px solid #e5e7eb !important;
    }

    /* Stat cards: crisp white, subtle border instead of relying on shadow alone */
    .fi-wi-stats-overview-stat {
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }

    /* Active nav item highlight — teal instead of default */
    .fi-sidebar-nav-item.fi-active {
        background: rgba(20, 184, 166, 0.08) !important;
        border-radius: 8px !important;
    }
</style>

<script>
    document.addEventListener('click', function(e) {
        var link = e.target.closest('a');
        if (link && link.querySelector('img[src*="brand-logo.svg"]')) {
            e.preventDefault();
            window.location.href = '{{ url('/') }}';
        }
    });
</script>
