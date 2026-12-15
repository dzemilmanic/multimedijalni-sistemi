const toggle = document.querySelector('.toggle');
const panel = document.querySelector('.panel');
const top_ = document.querySelector('.totop');
function setPanel(open) {
  panel.classList.toggle('open', open);
  toggle.setAttribute('aria-expanded', open);
}
toggle.addEventListener('click', e => { e.stopPropagation(); setPanel(!panel.classList.contains('open')); });
document.addEventListener('click', e => { if (!panel.contains(e.target)) setPanel(false); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') setPanel(false); });
window.addEventListener('scroll', () => top_.classList.toggle('show', window.scrollY > 400));
top_.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
