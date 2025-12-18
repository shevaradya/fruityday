document.addEventListener("DOMContentLoaded", () => {
  const hero = document.querySelector(".hero-visual");
  if (!hero) return;

  const track = hero.querySelector(".slides");
  const slides = Array.from(hero.querySelectorAll(".slide"));
  const dots = Array.from(hero.querySelectorAll(".carousel-dots button"));

  if (!slides.length || !track) return;

  let index = 0;
  const go = (i) => {
    index = (i + slides.length) % slides.length;
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach((d, idx) => d.classList.toggle("active", idx === index));
  };

  const next = () => go(index + 1);

  dots.forEach((dot, idx) => dot.addEventListener("click", () => go(idx)));

  go(0);
  setInterval(next, 5000);
});

