
document.addEventListener("DOMContentLoaded", function () {

    // Generate random product code
    const productCodeInput = document.getElementById("productCode");

    function generateProductCode() {
        const characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        let randomCode = "THR-";

        for (let i = 0; i < 6; i++) {
            randomCode += characters.charAt(
                Math.floor(Math.random() * characters.length)
            );
        }

        return randomCode;
    }

    // Generate code when opening the Add Product modal
    const addProductModal = document.getElementById("addProductModal");

    if (addProductModal && productCodeInput) {
        addProductModal.addEventListener("show.bs.modal", function () {
            productCodeInput.value = generateProductCode();
        });
    }
    const searchInput = document.getElementById("searchProduct");
    const categoryFilter = document.getElementById("categoryFilter");
    const table = document.getElementById("inventoryTable");

    if (!searchInput || !categoryFilter || !table) {
        return;
    }

    function filterProducts() {

        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedCategory = categoryFilter.value.toLowerCase();

        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(function (row) {

            const productCode = row.cells[0].textContent.toLowerCase();
            const productName = row.cells[1].textContent.toLowerCase();
            const category = row.cells[2].textContent.toLowerCase().trim();

            const matchesSearch =
                productCode.includes(searchValue) ||
                productName.includes(searchValue);

            const matchesCategory =
                selectedCategory === "" ||
                category === selectedCategory;

            row.style.display =
                matchesSearch && matchesCategory ? "" : "none";

        });
    }

    searchInput.addEventListener("input", filterProducts);
    categoryFilter.addEventListener("change", filterProducts);

});
