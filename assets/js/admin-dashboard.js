import { Chart } from "@/components/ui/chart"
// Admin Dashboard JavaScript
document.addEventListener("DOMContentLoaded", () => {
  // Tab switching functionality
  const menuItems = document.querySelectorAll(".menu-item")
  const tabContents = document.querySelectorAll(".tab-content")

  function switchTab(tabName) {
    // Update menu items
    menuItems.forEach((item) => {
      item.classList.remove("active")
      if (item.dataset.tab === tabName) {
        item.classList.add("active")
      }
    })

    // Update tab contents
    tabContents.forEach((content) => {
      content.classList.remove("active")
      if (content.id === tabName) {
        content.classList.add("active")
      }
    })
  }

  // Menu item click handlers
  menuItems.forEach((item) => {
    item.addEventListener("click", function () {
      const tabName = this.dataset.tab
      switchTab(tabName)
    })
  })

  // Product management functions
  window.showAddProductModal = () => {
    const modal = new Modal(document.getElementById("addProductModal"))
    modal.show()
  }

  window.editProduct = (product) => {
    document.getElementById("edit_product_id").value = product.id
    document.getElementById("edit_name").value = product.name
    document.getElementById("edit_price").value = product.price
    document.getElementById("edit_stock").value = product.stock
    document.getElementById("edit_category").value = product.category
    document.getElementById("edit_description").value = product.description || ""
    document.getElementById("edit_image_url").value = product.image_url || ""

    const modal = new Modal(document.getElementById("editProductModal"))
    modal.show()
  }

  window.viewOrderDetails = (orderId) => {
    alert("Order details for Order #" + orderId + " - Feature coming soon!")
  }

  // Search functionality
  const productSearch = document.getElementById("productSearch")
  if (productSearch) {
    productSearch.addEventListener("input", function () {
      const searchTerm = this.value.toLowerCase()
      const tableRows = document.querySelectorAll(".admin-table tbody tr")

      tableRows.forEach((row) => {
        const productName = row.querySelector(".product-name")
        if (productName) {
          const text = productName.textContent.toLowerCase()
          if (text.includes(searchTerm)) {
            row.style.display = ""
          } else {
            row.style.display = "none"
          }
        }
      })
    })
  }

  // Category filter
  const categoryFilter = document.getElementById("categoryFilter")
  if (categoryFilter) {
    categoryFilter.addEventListener("change", function () {
      const selectedCategory = this.value
      const tableRows = document.querySelectorAll(".admin-table tbody tr")

      tableRows.forEach((row) => {
        const categoryBadge = row.querySelector(".category-badge")
        if (categoryBadge) {
          const category = categoryBadge.textContent
          if (!selectedCategory || category === selectedCategory) {
            row.style.display = ""
          } else {
            row.style.display = "none"
          }
        }
      })
    })
  }

  // Initialize charts
  initializeCharts()

  // Auto-refresh dashboard data every 30 seconds
  setInterval(() => {
    if (document.querySelector(".tab-content.active").id === "dashboard") {
      // Refresh dashboard data
      console.log("Refreshing dashboard data...")
    }
  }, 30000)
})

function initializeCharts() {
  // Sales Chart
  const salesCtx = document.getElementById("salesChart")
  if (salesCtx) {
    new Chart(salesCtx, {
      type: "line",
      data: {
        labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        datasets: [
          {
            label: "Sales",
            data: [12, 19, 3, 5, 2, 3, 9],
            borderColor: "#8B4513",
            backgroundColor: "rgba(139, 69, 19, 0.1)",
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          },
        },
        scales: {
          y: {
            beginAtZero: true,
          },
        },
      },
    })
  }

  // Revenue Chart
  const revenueCtx = document.getElementById("revenueChart")
  if (revenueCtx) {
    new Chart(revenueCtx, {
      type: "bar",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
        datasets: [
          {
            label: "Revenue",
            data: [1200, 1900, 800, 1500, 2000, 1800],
            backgroundColor: "#8B4513",
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      },
    })
  }

  // Products Chart
  const productsCtx = document.getElementById("productsChart")
  if (productsCtx) {
    new Chart(productsCtx, {
      type: "doughnut",
      data: {
        labels: ["Hot Coffee", "Cold Coffee", "Pastry", "Food"],
        datasets: [
          {
            data: [40, 30, 20, 10],
            backgroundColor: ["#8B4513", "#D2691E", "#CD853F", "#DEB887"],
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      },
    })
  }

  // Status Chart
  const statusCtx = document.getElementById("statusChart")
  if (statusCtx) {
    new Chart(statusCtx, {
      type: "pie",
      data: {
        labels: ["Completed", "Processing", "Pending", "Cancelled"],
        datasets: [
          {
            data: [60, 25, 10, 5],
            backgroundColor: ["#28a745", "#17a2b8", "#ffc107", "#dc3545"],
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      },
    })
  }

  // Customer Chart
  const customerCtx = document.getElementById("customerChart")
  if (customerCtx) {
    new Chart(customerCtx, {
      type: "line",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
        datasets: [
          {
            label: "New Customers",
            data: [5, 10, 8, 15, 12, 18],
            borderColor: "#D2691E",
            backgroundColor: "rgba(210, 105, 30, 0.1)",
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      },
    })
  }
}

// Modal class definition
class Modal {
  constructor(element) {
    this.element = element
  }

  show() {
    this.element.style.display = "block"
  }

  hide() {
    this.element.style.display = "none"
  }
}
