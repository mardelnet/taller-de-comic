import PhotoSwipeLightbox from './photoswipe-lightbox.esm.min.js';

const lightbox = new PhotoSwipeLightbox({
  gallery: '.wp-block-gallery',
  children: 'a[data-pswp-width]',
  pswpModule: () => import('./photoswipe.esm.min.js'),
});

lightbox.on('uiRegister', () => {
  lightbox.pswp.ui.registerElement({
    name: 'custom-caption',
    order: 9,
    isButton: false,
    appendTo: 'root',
    onInit: (el, pswp) => {
      pswp.on('change', () => {
        const link = pswp.currSlide.data.element;
        const html =
          link?.dataset.pswpCaption ||                                   // HTML from the attribute
          link?.closest('figure')?.querySelector('figcaption')?.innerHTML ||
          '';
        el.innerHTML = html;
        el.hidden = !html;

        // open caption links safely in a new tab (optional)
        el.querySelectorAll('a').forEach((a) => {
          a.target = '_blank';
          a.rel = 'noopener noreferrer';
        });
      });
    },
  });
});

lightbox.init();