document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".delete-form").forEach(form => {
    form.addEventListener("submit", event => {
      const name = form.dataset.product || "this product";
      if (!confirm(`Delete "${name}"? This action cannot be undone.`)) event.preventDefault();
    });
  });

  const form = document.getElementById("productForm");
  if (form) {
    form.addEventListener("submit", event => {
      const purchase = form.querySelector('[name="purchase_date"]');
      const expiry = form.querySelector('[name="expiry_date"]');
      if (purchase && expiry && purchase.value && expiry.value && expiry.value < purchase.value) {
        event.preventDefault();
        alert("Expiry date cannot be earlier than purchase date.");
        expiry.focus();
      }
    });
  }
});
