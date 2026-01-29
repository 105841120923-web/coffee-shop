// Coffee Shop Theme JavaScript

// Import AOS and bootstrap
import AOS from "aos"
import bootstrap from "bootstrap"

document.addEventListener("DOMContentLoaded", () => {
  // Initialize AOS (Animate On Scroll)
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 800,
      easing: "ease-in-out",
      once: true,
      offset: 100,
    })
  }

  // Loading overlay
  const loadingOverlay = document.getElementById("loadingOverlay")

  // Show loading on page load
  window.addEventListener("load", () => {
    setTimeout(() => {
      if (loadingOverlay) {
        loadingOverlay.classList.remove("show")
      }
    }, 1000)
  })

  // Navbar scroll effect
  const navbar = document.querySelector(".coffee-navbar")

  window.addEventListener("scroll", () => {
    if (window.scrollY > 100) {
      navbar.classList.add("scrolled")
    } else {
      navbar.classList.remove("scrolled")
    }
  })

  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault()
      const target = document.querySelector(this.getAttribute("href"))
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        })
      }
    })
  })

  // Add to cart functionality with proper quantity handling
  const addToCartButtons = document.querySelectorAll(".add-to-cart")
  const toast = document.getElementById("cartToast")
  let bootstrapToast

  if (toast) {
    bootstrapToast = new bootstrap.Toast(toast)
  }

  addToCartButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const productId = this.dataset.id
      const productName = this.dataset.name
      const productPrice = this.dataset.price

      // Get quantity from quantity selector if exists
      const productCard = this.closest(".product-card, .product-card-menu")
      const qtyInput = productCard ? productCard.querySelector(".qty-input") : null
      const quantity = qtyInput ? Number.parseInt(qtyInput.value) : 1

      // Add loading state
      const originalText = this.innerHTML
      this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...'
      this.disabled = true

      // Send AJAX request to add item to cart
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
            // Show success toast
            if (bootstrapToast) {
              const toastBody = toast.querySelector(".toast-body")
              toastBody.innerHTML = `<i class="fas fa-check-circle me-2 text-success"></i>${quantity} x ${productName} added to cart!`
              bootstrapToast.show()
            }

            // Update cart badge
            window.CoffeeShop.updateCartBadge()

            // Add success animation
            this.classList.add("btn-success")
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!'

            // Reset quantity selector if exists
            if (qtyInput) {
              qtyInput.value = 1
            }

            // Reset button after 2 seconds
            setTimeout(() => {
              this.classList.remove("btn-success")
              this.innerHTML = originalText
              this.disabled = false
            }, 2000)
          } else {
            // Show error message
            if (bootstrapToast) {
              const toastBody = toast.querySelector(".toast-body")
              toastBody.innerHTML = `<i class="fas fa-exclamation-circle me-2 text-danger"></i>${data.message || "Failed to add item to cart"}`
              bootstrapToast.show()
            }

            // Reset button on error
            this.innerHTML = originalText
            this.disabled = false
          }
        })
        .catch((error) => {
          console.error("Error:", error)

          // Show error toast
          if (bootstrapToast) {
            const toastBody = toast.querySelector(".toast-body")
            toastBody.innerHTML = `<i class="fas fa-exclamation-circle me-2 text-danger"></i>Network error. Please try again.`
            bootstrapToast.show()
          }

          // Reset button on error
          this.innerHTML = originalText
          this.disabled = false
        })
    })
  })

  // Parallax effect for hero section
  window.addEventListener("scroll", () => {
    const scrolled = window.pageYOffset
    const heroSection = document.querySelector(".hero-section")

    if (heroSection) {
      const rate = scrolled * -0.5
      heroSection.style.transform = `translateY(${rate}px)`
    }
  })

  // Fade in animation for elements
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible")
      }
    })
  }, observerOptions)

  // Observe elements with fade-in class
  document.querySelectorAll(".fade-in").forEach((el) => {
    observer.observe(el)
  })

  // Product card hover effects
  document.querySelectorAll(".product-card").forEach((card) => {
    card.addEventListener("mouseenter", function () {
      this.style.transform = "translateY(-10px) scale(1.02)"
    })

    card.addEventListener("mouseleave", function () {
      this.style.transform = "translateY(0) scale(1)"
    })
  })

  // Newsletter form submission
  const newsletterForm = document.querySelector(".newsletter-form")
  if (newsletterForm) {
    newsletterForm.addEventListener("submit", function (e) {
      e.preventDefault()
      const email = this.querySelector('input[type="email"]').value

      if (email) {
        // Simulate newsletter subscription
        const button = this.querySelector("button")
        const originalHTML = button.innerHTML

        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>'
        button.disabled = true

        setTimeout(() => {
          button.innerHTML = '<i class="fas fa-check"></i>'
          button.classList.add("btn-success")

          setTimeout(() => {
            button.innerHTML = originalHTML
            button.classList.remove("btn-success")
            button.disabled = false
            this.reset()
          }, 2000)
        }, 1000)
      }
    })
  }

  // Quick view functionality
  document.querySelectorAll(".btn-quick-view").forEach((button) => {
    button.addEventListener("click", (e) => {
      e.stopPropagation()
      // Quick view modal functionality can be added here
      console.log("Quick view clicked")
    })
  })

  // Favorite functionality
  document.querySelectorAll(".btn-favorite").forEach((button) => {
    button.addEventListener("click", function (e) {
      e.stopPropagation()
      this.classList.toggle("active")

      if (this.classList.contains("active")) {
        this.style.color = "#dc3545"
        this.innerHTML = '<i class="fas fa-heart"></i>'
      } else {
        this.style.color = ""
        this.innerHTML = '<i class="far fa-heart"></i>'
      }
    })
  })

  // Initialize tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl))

  // Preload images
  function preloadImages() {
    const images = document.querySelectorAll("img[data-src]")
    images.forEach((img) => {
      img.src = img.dataset.src
      img.removeAttribute("data-src")
    })
  }

  // Call preload images
  preloadImages()

  // Add loading animation to page transitions
  document.querySelectorAll('a[href^="menu.php"], a[href^="order.php"], a[href^="admin.php"]').forEach((link) => {
    link.addEventListener("click", (e) => {
      if (loadingOverlay) {
        loadingOverlay.classList.add("show")
      }
    })
  })
})

// Utility functions
function showNotification(message, type = "success") {
  const notification = document.createElement("div")
  notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`
  notification.style.cssText = "top: 100px; right: 20px; z-index: 9999; min-width: 300px;"
  notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `

  document.body.appendChild(notification)

  setTimeout(() => {
    notification.remove()
  }, 5000)
}

// Export functions for use in other scripts
window.CoffeeShop = {
  showNotification,
  updateCartBadge: () => {
    // This function is defined in the main scope above
    fetch("cart_handler.php?action=count")
      .then((response) => response.json())
      .then((data) => {
        const badge = document.querySelector(".cart-badge")
        if (data.count > 0) {
          if (badge) {
            badge.textContent = data.count
          } else {
            // Create badge if doesn't exist
            const orderLink = document.querySelector('a[href="order.php"]')
            if (orderLink) {
              const newBadge = document.createElement("span")
              newBadge.className = "cart-badge"
              newBadge.textContent = data.count
              orderLink.appendChild(newBadge)
            }
          }
        } else if (badge) {
          badge.remove()
        }
      })
      .catch((error) => {
        console.error("Error updating cart badge:", error)
      })
  },
}
