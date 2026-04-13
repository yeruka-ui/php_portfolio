// Page loader
window.addEventListener('load', function () {
    var loader = document.getElementById('page-loader');
    if (!loader) return;
    setTimeout(function () {
        loader.classList.add('done');
        setTimeout(function () { loader.remove(); }, 850);
    }, 700);
});

// Scroll progress bar
(function () {
    var bar = document.getElementById('scroll-progress');
    if (!bar) return;
    window.addEventListener('scroll', function () {
        var scrolled = window.scrollY / (document.documentElement.scrollHeight - window.innerHeight);
        bar.style.width = Math.min(scrolled * 100, 100) + '%';
    }, { passive: true });
})();
