// Build config for the static guest landing page stylesheet.
// The full landing.css still ships to the Vue-driven landing routes
// (directory/explore); this pass extracts only the rules the static
// entry document uses, so they can be inlined into the HTML.
module.exports = {
    css: ['public/css/landing.css'],
    content: ['resources/views/site/landing.blade.php'],
    output: 'public/css/landing-static.css',
    // Classes toggled at runtime by the page's inline script.
    safelist: ['show', 'bg-black', 'fa-chevron-left', 'fa-chevron-down', 'text-primary', 'collapsed', 'collapse'],
};
