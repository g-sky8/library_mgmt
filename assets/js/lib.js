const search   = document.getElementById("search");
const genre    = document.getElementById("genre");
const yearMin  = document.getElementById("yearMin");
const yearMax  = document.getElementById("yearMax");
const tbody    = document.querySelector("#booksTable tbody");

let timer;

function applyFilters() {
  clearTimeout(timer);

  timer = setTimeout(() => {
    const params = new URLSearchParams({
      search: search.value,
      genre: genre.value,
      yearMin: yearMin.value,
      yearMax: yearMax.value
    });

    fetch("search.php?" + params.toString())
      .then(response => response.text())
      .then(html => {
        tbody.innerHTML = html;
      });
  }, 300);
}

[search, genre, yearMin, yearMax].forEach(element => {
  if (element) {
    element.addEventListener("input", applyFilters);
  }
});

document.addEventListener("DOMContentLoaded", () => {
  // Filter form submission (AJAX)
  const filterForm = document.getElementById("filterForm");
  if (filterForm) {
    filterForm.addEventListener("submit", function(e) {
      e.preventDefault(); // prevent page reload
      applyFilters();
    });
  }
});
