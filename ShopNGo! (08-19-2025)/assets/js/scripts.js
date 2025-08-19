// SHOPNGO - JavaScript Functions

// Header Functions
function doSearch() {
  const searchInput = document.getElementById("searchBox")
  const searchTerm = searchInput.value.trim()

  if (searchTerm === "") {
    alert("Please type something to search for products!")
    return
  }

  console.log("Searching for:", searchTerm)
  alert("Searching SHOPNGO for: " + searchTerm)
}

function showLocation() {
  console.log("Location button clicked")
  alert("Location feature coming soon!")
}

function openChecklist() {
  console.log("Checklist button clicked")
  alert("Checklist feature coming soon!")
}

function openCart() {
  console.log("Shopping bag clicked")
  alert("Opening your shopping cart...")
}

function openProfile() {
  console.log("Profile button clicked")
  alert("Opening user profile options...")
}

function goToPage(pageName) {
  console.log("Navigating to:", pageName)
  alert("You clicked: " + pageName.toUpperCase() + " page")
}

// Registration Functions
function handleSubmit(event) {
  event.preventDefault()

  const email = document.getElementById("email").value
  const password = document.getElementById("password").value

  if (!email || !password) {
    alert("Please fill in all required fields!")
    return
  }

  console.log("Customer registration attempt:", { email: email })
  alert("Registration successful!\nEmail: " + email + "\nWelcome to SHOPNGO!")
}

function handleStaffSubmit(event) {
  event.preventDefault()

  const staffId = document.getElementById("staffId").value
  const fullName = document.getElementById("fullName").value
  const password = document.getElementById("password").value

  if (!staffId || !fullName || !password) {
    alert("Please fill in all required fields!")
    return
  }

  if (staffId.length < 3) {
    alert("Staff ID must be at least 3 characters long!")
    return
  }

  console.log("Staff registration attempt:", {
    staffId: staffId,
    fullName: fullName,
  })
  alert(
    "Staff registration successful!\nStaff ID: " +
      staffId +
      "\nName: " +
      fullName +
      "\nWelcome to SHOPNGO Staff Portal!",
  )
}

function createAccount() {
  console.log("Create account link clicked")
  alert("Redirecting to account creation page...")
}

function forgotPassword() {
  console.log("Forgot password clicked")
  alert("Password reset link will be sent to your email!")
}

// Footer Functions
function contactUs() {
  console.log("Contact us button clicked")
  alert("Opening contact form...")
}

// Form Validation
document.addEventListener("DOMContentLoaded", () => {
  // Search functionality
  const searchBox = document.getElementById("searchBox")
  if (searchBox) {
    searchBox.addEventListener("keypress", (event) => {
      if (event.key === "Enter") {
        doSearch()
      }
    })
  }

  // Customer registration validation
  const emailInput = document.getElementById("email")
  const passwordInput = document.getElementById("password")

  if (emailInput) {
    emailInput.addEventListener("blur", function () {
      if (this.value && !this.value.includes("@")) {
        alert("Please enter a valid email address!")
      }
    })
  }

  if (passwordInput) {
    passwordInput.addEventListener("blur", function () {
      if (this.value && this.value.length < 6) {
        alert("Password should be at least 6 characters long!")
      }
    })
  }

  // Staff registration validation
  const staffIdInput = document.getElementById("staffId")
  const fullNameInput = document.getElementById("fullName")

  if (staffIdInput) {
    staffIdInput.addEventListener("blur", function () {
      if (this.value && this.value.length < 3) {
        alert("Staff ID should be at least 3 characters long!")
      }
    })
  }

  if (fullNameInput) {
    fullNameInput.addEventListener("blur", function () {
      if (this.value && this.value.length < 2) {
        alert("Please enter your full name!")
      }
    })
  }

  console.log("SHOPNGO website loaded successfully! 🛒")
})
