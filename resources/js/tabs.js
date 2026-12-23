/**
 * The section tabs: one section shows at a time, and the address keeps the
 * same #projects style fragments the sections had when they were stacked, so
 * old links, the header links and the Back button all open the right tab.
 *
 * With JavaScript off the tabs stay hidden and every section shows (see the
 * scripting media query in site.css).
 */

const tablist = document.querySelector('[data-tabs]');

if (tablist) {
    const tabs = [...tablist.querySelectorAll('[role="tab"]')];
    const panelOf = (tab) => document.getElementById(tab.getAttribute('aria-controls'));
    const sectionOf = (tab) => tab.id.replace('tab-', '');
    const tabFor = (hash) => tabs.find((tab) => `#${sectionOf(tab)}` === hash);

    const select = (tab) => {
        tabs.forEach((other) => {
            const selected = other === tab;

            other.setAttribute('aria-selected', String(selected));
            other.tabIndex = selected ? 0 : -1;
            panelOf(other).toggleAttribute('data-tab-active', selected);
        });

        /** On a narrow phone the strip scrolls sideways; keep the chosen tab in view. */
        tablist.scrollLeft = tab.offsetLeft - (tablist.clientWidth - tab.offsetWidth) / 2;
    };

    /** The strip is sticky, so its own position says nothing once stuck. The open panel starts right below it. */
    const stripTop = () => {
        const panel = panelOf(tabs.find((tab) => tab.getAttribute('aria-selected') === 'true'));

        return panel.getBoundingClientRect().top + window.scrollY - tablist.offsetHeight;
    };

    const choose = (tab) => {
        select(tab);
        history.replaceState(history.state, '', `#${sectionOf(tab)}`);

        /** Part way down a long section, start the new one from its top. */
        if (window.scrollY > stripTop()) {
            window.scrollTo({ top: stripTop(), behavior: 'instant' });
        }
    };

    tabs.forEach((tab) => tab.addEventListener('click', () => choose(tab)));

    tablist.addEventListener('keydown', (event) => {
        const current = tabs.indexOf(document.activeElement);
        const next = {
            ArrowLeft: (current - 1 + tabs.length) % tabs.length,
            ArrowRight: (current + 1) % tabs.length,
            Home: 0,
            End: tabs.length - 1,
        }[event.key];

        if (current === -1 || next === undefined) {
            return;
        }

        event.preventDefault();
        choose(tabs[next]);
        tabs[next].focus({ preventScroll: true });
    });

    /** Links elsewhere on the page. Handled here because the browser cannot scroll to a hidden section. */
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');
        const tab = link && tabFor(link.hash);

        if (!tab || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();

        if (location.hash !== link.hash) {
            history.pushState(null, '', link.hash);
        }

        select(tab);
        tab.focus({ preventScroll: true });
        window.scrollTo({ top: stripTop() });
    });

    /** Back and Forward restore the scroll position themselves; only the tab has to follow. */
    window.addEventListener('popstate', () => {
        const tab = tabFor(location.hash);

        if (tab) {
            select(tab);
        }
    });

    const linked = tabFor(location.hash);

    if (linked) {
        select(linked);
        window.scrollTo({ top: stripTop(), behavior: 'instant' });
    }
}
