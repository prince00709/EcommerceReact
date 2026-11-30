(() => {
  "use strict";

  const year = document.getElementById("currentYear");
  if (year) {
    year.textContent = String(new Date().getFullYear());
  }

  document.querySelectorAll(".social-card").forEach((card) => {
    card.addEventListener("pointerdown", () => {
      card.classList.add("is-pressed");
    });

    const clearPressed = () => {
      card.classList.remove("is-pressed");
    };

    card.addEventListener("pointerup", clearPressed);
    card.addEventListener("pointercancel", clearPressed);
    card.addEventListener("pointerleave", clearPressed);
  });
})();
