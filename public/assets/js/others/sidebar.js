let sidebar_button = document.querySelector("#sidebar-button");
let sidebar = document.querySelector(".sidebar");

sidebar_button.onclick = function() {
    sidebar.classList.toggle("active");
}
