document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-qty-btn]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const input = document.querySelector(`#${btn.dataset.target}`);
      if (!input) return;
      const step = btn.dataset.qtyBtn === "inc" ? 1 : -1;
      const current = parseInt(input.value, 10) || 1;
      const next = Math.max(1, current + step);
      input.value = next;
    });
  });
});

