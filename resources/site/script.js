const header = document.getElementById('siteHeader');
const menuBtn = document.getElementById('menuBtn');
const mobileNav = document.getElementById('mobileNav');
const toTop = document.getElementById('toTop');
const form = document.getElementById('contactForm');
const formSuccess = document.getElementById('formSuccess');
const navLinks = document.querySelectorAll('.desktop-nav a, .mobile-nav a');
const heroVideo = document.querySelector('.hero-video');
const imageLightbox = document.getElementById('imageLightbox');
const lightboxImage = document.getElementById('lightboxImage');
const lightboxCaption = document.getElementById('lightboxCaption');
const lightboxClose = document.getElementById('lightboxClose');

if(heroVideo){
  heroVideo.muted = true;
  heroVideo.defaultMuted = true;
  const playback = heroVideo.play();
  if(playback) playback.catch(() => {});
}

if(imageLightbox && lightboxImage && lightboxClose){
  const contentImages = document.querySelectorAll('.image-mosaic img, .equipment-card img, .gallery-grid img, .documents-grid img');
  let lastImageTrigger = null;

  function openLightbox(image){
    lastImageTrigger = image;
    let imageSource = image.currentSrc || image.src;

    try{
      const largeImageUrl = new URL(imageSource);
      if(largeImageUrl.hostname.includes('images.unsplash.com')){
        largeImageUrl.searchParams.set('w', window.matchMedia('(max-width: 820px)').matches ? '1000' : '1600');
        largeImageUrl.searchParams.delete('h');
        imageSource = largeImageUrl.href;
      }
    }catch(error){}

    const nearbyCaption = image.closest('figure')?.querySelector('figcaption')?.textContent.trim();
    const caption = nearbyCaption || image.alt || 'صورة من الموقع';
    lightboxImage.src = imageSource;
    lightboxImage.alt = caption;
    lightboxCaption.textContent = caption;
    imageLightbox.classList.add('open');
    imageLightbox.setAttribute('aria-hidden', 'false');
    document.body.classList.add('lightbox-open');
    lightboxClose.focus();
  }

  function closeLightbox(){
    imageLightbox.classList.remove('open');
    imageLightbox.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('lightbox-open');
    lightboxImage.removeAttribute('src');
    if(lastImageTrigger) lastImageTrigger.focus();
  }

  contentImages.forEach(image => {
    image.classList.add('lightbox-enabled');
    image.setAttribute('tabindex', '0');
    image.setAttribute('role', 'button');
    image.setAttribute('aria-haspopup', 'dialog');
    image.setAttribute('aria-label', `عرض صورة ${image.alt || ''} بحجم كبير`.trim());
    image.addEventListener('click', () => openLightbox(image));
    image.addEventListener('keydown', event => {
      if(event.key === 'Enter' || event.key === ' '){
        event.preventDefault();
        openLightbox(image);
      }
    });
  });

  lightboxClose.addEventListener('click', closeLightbox);
  imageLightbox.addEventListener('click', event => {
    if(event.target === imageLightbox) closeLightbox();
  });
  document.addEventListener('keydown', event => {
    if(event.key === 'Escape' && imageLightbox.classList.contains('open')) closeLightbox();
  });
}

function onScroll(){
  const y = window.scrollY;
  header.classList.toggle('scrolled', y > 50);
  toTop.classList.toggle('show', y > 500);

  let current = 'hero';
  document.querySelectorAll('main section[id]').forEach(section => {
    const top = section.offsetTop - 140;
    if (y >= top) current = section.id;
  });
  document.querySelectorAll('.desktop-nav a').forEach(link => {
    link.classList.toggle('active', link.getAttribute('href') === `#${current}`);
  });
}

window.addEventListener('scroll', onScroll);
onScroll();

menuBtn.addEventListener('click', () => {
  const open = mobileNav.classList.toggle('open');
  menuBtn.classList.toggle('active', open);
  header.classList.toggle('menu-open', open);
  menuBtn.setAttribute('aria-expanded', String(open));
});

navLinks.forEach(link => {
  link.addEventListener('click', () => {
    mobileNav.classList.remove('open');
    menuBtn.classList.remove('active');
    header.classList.remove('menu-open');
    menuBtn.setAttribute('aria-expanded', 'false');
  });
});

toTop.addEventListener('click', () => window.scrollTo({top: 0, behavior: 'smooth'}));

if(form){
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);
    const name = String(formData.get('name') || '').trim();
    const phone = String(formData.get('phone') || '').trim();
    const email = String(formData.get('email') || '').trim();
    const message = String(formData.get('message') || '').trim();
    const whatsappNumber = '218911234567';
    const whatsappMessage = [
      'مرحباً، أرغب في التواصل مع شركة وادي الريف.',
      '',
      `الاسم: ${name}`,
      `رقم الهاتف: ${phone}`,
      email ? `البريد الإلكتروني: ${email}` : null,
      '',
      'الرسالة:',
      message
    ].filter(line => line !== null).join('\n');
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(whatsappMessage)}`;

    formSuccess.classList.add('show');
    window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
    setTimeout(() => formSuccess.classList.remove('show'), 5000);
  });
}

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
