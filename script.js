const buttons = document.querySelectorAll(".filter-btn");
const items = document.querySelectorAll(".menu-item");

buttons.forEach(button => {
  button.addEventListener("click", () => {

    // Remove active class from all buttons
    buttons.forEach(btn => btn.classList.remove("active"));
    button.classList.add("active");

    const filter = button.getAttribute("data-filter");

    items.forEach(item => {
      if (filter === "all" || item.dataset.category === filter) {
        item.style.display = "block";
      } else {
        item.style.display = "none";
      }
    });

  });
});
