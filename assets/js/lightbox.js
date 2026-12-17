import PhotoSwipeLightbox from './photoswipe-lightbox.esm.min.js';

new PhotoSwipeLightbox({
  gallery: '.wp-block-gallery',
  children: 'a[data-pswp-width]',
  pswpModule: () => import('./photoswipe.esm.min.js'),
}).init();