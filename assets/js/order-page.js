// Order Page JavaScript
document.addEventListener("DOMContentLoaded", () => {
  // Enhanced cart quantity controls with validation
  window.updateQuantity = (id, change) => {
    // Get current item data first
    fetch("cart_handler.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `action=get&id=${id}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (!data.success) {
          throw new Error(data.message || "Item not found")
        }

        const currentQty = data.item.quantity || 1
        const newQty = currentQty + change

        if (newQty <= 0) {
          // Remove item if quantity becomes 0 or less
          window.removeItem(id)
          return
        }

        if (newQty > 10) {
          alert("Maximum quantity is 10 per item")
          return
        }

        // Update quantity
        return fetch("cart_handler.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: `action=update&id=${id}&quantity=${newQty}`,
        })
      })
      .then((response) => {
        if (response) {
          return response.json()
        }
      })
      .then((data) => {
        if (data && data.success) {
          // Reload page to show updated cart
          location.reload()
        } else if (data) {
          alert(data.message || "Failed to update quantity")
        }
      })
      .catch((error) => {
        console.error("Error:", error)
        alert("Error updating quantity: " + error.message)
      })
  }

  // Enhanced remove item with confirmation
  window.removeItem = (id) => {
    if (!confirm("Remove this item from cart?")) {
      return
    }

    fetch("cart_handler.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `action=remove&id=${id}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          // Show success message
          if (window.CoffeeShop) {
            window.CoffeeShop.showNotification("Item removed from cart", "success")
          }

          // Reload page after short delay
          setTimeout(() => {
            location.reload()
          }, 1000)
        } else {
          alert(data.message || "Failed to remove item")
        }
      })
      .catch((error) => {
        console.error("Error:", error)
        alert("Error removing item")
      })
  }

  // Enhanced clear cart with confirmation
  window.clearCart = () => {
    if (!confirm("Clear all items from cart? This action cannot be undone.")) {
      return
    }

    fetch("cart_handler.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: "action=clear",
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          // Show success message
          if (window.CoffeeShop) {
            window.CoffeeShop.showNotification("Cart cleared successfully", "success")
          }

          // Reload page after short delay
          setTimeout(() => {
            location.reload()
          }, 1000)
        } else {
          alert(data.message || "Failed to clear cart")
        }
      })
      .catch((error) => {
        console.error("Error:", error)
        alert("Error clearing cart")
      })
  }

  // Order progress animation
  const progressSteps = document.querySelectorAll(".progress-step")
  progressSteps.forEach((step, index) => {
    setTimeout(() => {
      step.style.opacity = "0"
      step.style.transform = "translateY(20px)"

      setTimeout(() => {
        step.style.transition = "all 0.5s ease"
        step.style.opacity = "1"
        step.style.transform = "translateY(0)"
      }, 100)
    }, index * 200)
  })

  // Form validation
  const checkoutForm = document.querySelector(".checkout-form")
  if (checkoutForm) {
    checkoutForm.addEventListener("submit", function (e) {
      const requiredFields = this.querySelectorAll("[required]")
      let isValid = true

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          field.classList.add("is-invalid")
          isValid = false
        } else {
          field.classList.remove("is-invalid")
        }
      })

      if (!isValid) {
        e.preventDefault()
        alert("Please fill in all required fields.")
      }
    })
  }

  // Add real-time cart total calculation
  function updateCartTotals() {
    fetch("cart_handler.php?action=list")
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          const subtotal = data.total
          const deliveryFee = 10000
          const tax = subtotal * 0.1
          const total = subtotal + deliveryFee + tax

          // Update display elements
          const subtotalElements = document.querySelectorAll(".cart-subtotal")
          const totalElements = document.querySelectorAll(".cart-total")

          subtotalElements.forEach((el) => {
            el.textContent = `Rp ${subtotal.toLocaleString("id-ID")}`
          })

          totalElements.forEach((el) => {
            el.textContent = `Rp ${total.toLocaleString("id-ID")}`
          })
        }
      })
      .catch((error) => {
        console.error("Error updating totals:", error)
      })
  }

  // Call updateCartTotals on page load
  updateCartTotals()
})
