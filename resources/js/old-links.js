/**
 * The sections used to share the home page, at addresses such as /#projects.
 * The server never sees a fragment, so links from back then are sent on to the
 * section's own page here. The header links say which pages there are.
 */

if (location.pathname === '/' && location.hash) {
    const link = [...document.querySelectorAll('[data-nav-panel] a')]
        .find((page) => page.pathname === `/${location.hash.slice(1)}`);

    if (link) {
        location.replace(link.href);
    }
}
