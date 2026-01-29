// Menu Page JavaScript
document.addEventListener("DOMContentLoaded", () => {
  // Initialize AOS
  const AOS = window.AOS // Declare the AOS variable
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 600,
      easing: "ease-in-out",
      once: true,
    })
  }

  // Category filter functionality
  window.filterByCategory = (category) => {
    const url = new URL(window.location)
    if (category) {
      url.searchParams.set("category", category)
    } else {
      url.searchParams.delete("category")
    }
    window.location.href = url.toString()
  }

  // Quantity selector functionality
  window.updateQuantity = (button, change) => {
    const qtyInput = button.parentElement.querySelector(".qty-input")
    const currentValue = Number.parseInt(qtyInput.value)
    let newValue = currentValue + change

    if (newValue < 1) newValue = 1
    if (newValue > 10) newValue = 10

    qtyInput.value = newValue
  }

  // Add to cart with quantity and better error handling
  document.querySelectorAll(".add-to-cart").forEach((button) => {
    button.addEventListener("click", function () {
      const productCard = this.closest(".product-card-menu")
      const qtyInput = productCard.querySelector(".qty-input")
      const quantity = qtyInput ? Number.parseInt(qtyInput.value) : 1

      const productId = this.dataset.id
      const productName = this.dataset.name
      const productPrice = this.dataset.price

      // Validate inputs
      if (!productId || !productName || !productPrice) {
        alert("Invalid product data")
        return
      }

      // Show loading state
      const originalText = this.innerHTML
      this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...'
      this.disabled = true

      // Send request to add item to cart
      fetch("cart_handler.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `action=add&id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}&quantity=${quantity}`,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            // Show success state
            this.classList.add("btn-success")
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!'

            // Update cart badge
            if (window.CoffeeShop) {
              window.CoffeeShop.updateCartBadge()
            }

            // Show success notification
            if (window.CoffeeShop) {
              window.CoffeeShop.showNotification(`${quantity} x ${productName} added to cart!`, "success")
            }

            // Reset quantity to 1
            if (qtyInput) qtyInput.value = 1

            // Reset button after 2 seconds
            setTimeout(() => {
              this.classList.remove("btn-success")
              this.innerHTML = originalText
              this.disabled = false
            }, 2000)
          } else {
            // Show error
            if (window.CoffeeShop) {
              window.CoffeeShop.showNotification(data.message || "Failed to add item to cart", "danger")
            }

            this.innerHTML = originalText
            this.disabled = false
          }
        })
        .catch((error) => {
          console.error("Error:", error)

          if (window.CoffeeShop) {
            window.CoffeeShop.showNotification("Network error. Please try again.", "danger")
          }

          this.innerHTML = originalText
          this.disabled = false
        })
    })
  })
})
