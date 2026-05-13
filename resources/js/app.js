import 'bootstrap';

// MI Watch - interactivity for image gallery (home)
document.addEventListener('DOMContentLoaded', () => {
  const galleryEl = document.querySelector('[data-mi-gallery]');
  if (!galleryEl) return;

  const previewImg = galleryEl.querySelector('[data-mi-preview-img]');
  const previewTitle = galleryEl.querySelector('[data-mi-preview-title]');
  const previewDesc = galleryEl.querySelector('[data-mi-preview-desc]');

  const setActive = (node) => {
    galleryEl.querySelectorAll('[data-mi-active]').forEach((el) => {
      el.classList.remove('active');
      if (el !== node) el.setAttribute('aria-selected', 'false');
    });
    if (node) {
      node.classList.add('active');
      node.setAttribute('aria-selected', 'true');
    }
  };

  const applyImage = (imgEl, triggerEl) => {
    if (!imgEl || !previewImg) return;

    const src = imgEl.getAttribute('data-full') || imgEl.getAttribute('src');
    const title = imgEl.getAttribute('data-title') || imgEl.getAttribute('alt') || 'MI Watch';
    const desc = imgEl.getAttribute('data-desc') || '';

    previewImg.src = src;
    previewImg.alt = title;
    if (previewTitle) previewTitle.textContent = title;
    if (previewDesc) previewDesc.textContent = desc;

    if (triggerEl) setActive(triggerEl);
  };

  // Tab/category buttons
  galleryEl.querySelectorAll('[data-mi-tab]').forEach((tabBtn) => {
    tabBtn.addEventListener('click', () => {
      const category = tabBtn.getAttribute('data-mi-tab');

      // Toggle thumbnails by data-category
      galleryEl.querySelectorAll('[data-mi-thumb]').forEach((thumbWrap) => {
        const cat = thumbWrap.getAttribute('data-category');
        const show = category === 'all' ? true : cat === category;
        thumbWrap.style.display = show ? '' : 'none';
      });

      setActive(tabBtn);

      // If current preview image isn't in category, set first visible thumbnail
      const thumbs = Array.from(galleryEl.querySelectorAll('[data-mi-thumb] img[data-full]'));
      const first = thumbs.find((img) => {
        const wrap = img.closest('[data-mi-thumb]');
        if (!wrap) return false;
        return wrap.style.display !== 'none';
      }) || thumbs[0];

      if (first) applyImage(first, tabBtn);

    });
  });

  // Click thumbnail
  galleryEl.querySelectorAll('[data-mi-thumb] img[data-full]').forEach((imgEl) => {
    imgEl.addEventListener('click', () => {
      const wrap = imgEl.closest('[data-mi-thumb]');
      const activeNode = wrap?.querySelector('[data-mi-active-thumb]');
      applyImage(imgEl, activeNode);

      // If image belongs to a category tab, update category tab to match
      const cat = wrap?.getAttribute('data-category');
      if (cat) {
        const tab = galleryEl.querySelector(`[data-mi-tab][data-mi-active="tab"][data-mi-tab="${cat}"]`);
        // (We won't rely on that selector; instead update first matching tab)
        const matchingTab = galleryEl.querySelector(`[data-mi-tab="${cat}"]`);
        if (matchingTab) setActive(matchingTab);
      }
    });
  });

  // Initial state: show all, set first thumbnail as preview
  const initialTab = galleryEl.querySelector('[data-mi-tab="all"]');
  if (initialTab) setActive(initialTab);

  const firstThumbImg = galleryEl.querySelector('[data-mi-thumb] img[data-full]');
  if (firstThumbImg) applyImage(firstThumbImg);
});

