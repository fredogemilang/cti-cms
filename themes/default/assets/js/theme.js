document.addEventListener('DOMContentLoaded', () => {
  // Mega Menu Toggle
  const megaMenuBtn = document.getElementById('used-case-trigger');
  const megaMenu = document.getElementById('used-case-megamenu');

  if (megaMenuBtn && megaMenu) {
    megaMenuBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      megaMenu.classList.toggle('hidden');
    });

    megaMenu.addEventListener('click', (e) => {
      e.stopPropagation();
    });

    document.addEventListener('click', (e) => {
      if (!megaMenu.contains(e.target) && !megaMenuBtn.contains(e.target)) {
        megaMenu.classList.add('hidden');
      }
    });
  }

  // Mobile Menu Drawer Toggle
  const mobileMenuOpenBtn = document.getElementById('mobile-menu-open');
  const mobileMenuCloseBtn = document.getElementById('mobile-menu-close');
  const mobileDrawer = document.getElementById('mobile-drawer');

  if (mobileMenuOpenBtn && mobileDrawer) {
    mobileMenuOpenBtn.addEventListener('click', (e) => {
      e.preventDefault();
      mobileDrawer.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    });
  }

  if (mobileMenuCloseBtn && mobileDrawer) {
    mobileMenuCloseBtn.addEventListener('click', (e) => {
      e.preventDefault();
      mobileDrawer.classList.add('hidden');
      document.body.style.overflow = '';
    });
  }

  if (mobileDrawer) {
    mobileDrawer.addEventListener('click', (e) => {
      if (e.target === mobileDrawer) {
        mobileDrawer.classList.add('hidden');
        document.body.style.overflow = '';
      }
    });
  }

  // Back to Top Button
  const backToTopBtn = document.getElementById('backToTopID');
  if (backToTopBtn) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 400) {
        backToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
        backToTopBtn.classList.add('opacity-100', 'pointer-events-auto');
      } else {
        backToTopBtn.classList.add('opacity-0', 'pointer-events-none');
        backToTopBtn.classList.remove('opacity-100', 'pointer-events-auto');
      }
    });

    backToTopBtn.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // WhatsApp Floating Button & Modal
  const waOpenBtn = document.getElementById('wa-floating-btn');
  const waModal = document.getElementById('wa-modal');
  const waCloseBtn = document.getElementById('wa-modal-close');

  if (waOpenBtn && waModal) {
    waOpenBtn.addEventListener('click', (e) => {
      e.preventDefault();
      waModal.classList.remove('hidden');
    });
  }

  if (waCloseBtn && waModal) {
    waCloseBtn.addEventListener('click', (e) => {
      e.preventDefault();
      waModal.classList.add('hidden');
    });
  }

  if (waModal) {
    waModal.addEventListener('click', (e) => {
      if (e.target === waModal) {
        waModal.classList.add('hidden');
      }
    });
  }

  // Video Lightbox Modal
  const videoModal = document.getElementById('video-modal');
  const videoFrame = document.getElementById('video-frame');
  const videoCloseBtn = document.getElementById('video-modal-close');
  const videoTriggers = document.querySelectorAll('[data-video-url]');

  videoTriggers.forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const url = trigger.getAttribute('data-video-url');
      if (videoFrame && videoModal) {
        videoFrame.src = url;
        videoModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  if (videoCloseBtn && videoModal) {
    videoCloseBtn.addEventListener('click', (e) => {
      e.preventDefault();
      closeVideoModal();
    });
  }

  if (videoModal) {
    videoModal.addEventListener('click', (e) => {
      if (e.target === videoModal) {
        closeVideoModal();
      }
    });
  }

  function closeVideoModal() {
    if (videoModal && videoFrame) {
      videoFrame.src = '';
      videoModal.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  // Accordions: Allow multiple items to stay open simultaneously (independent native toggle)

  // Insights Category Filter
  const filterBtns = document.querySelectorAll('.insight-filter-btn');
  const insightCards = document.querySelectorAll('.insight-card');

  if (filterBtns.length > 0 && insightCards.length > 0) {
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const category = btn.getAttribute('data-category');

        // Update active button state
        filterBtns.forEach((b) => {
          b.classList.remove('bg-brand-blue', 'text-white', 'shadow-sm');
          b.classList.add('bg-gray-100', 'text-gray-600');
        });
        btn.classList.remove('bg-gray-100', 'text-gray-600');
        btn.classList.add('bg-brand-blue', 'text-white', 'shadow-sm');

        // Filter cards
        insightCards.forEach((card) => {
          const cardCat = card.getAttribute('data-category');
          if (category === 'all' || cardCat === category) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }
});

