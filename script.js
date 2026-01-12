function login() {
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;

  // akun admin palsu
  if (username === "admin" && password === "admin123") {
    localStorage.setItem("login", "true");
    window.location.href = "dashboard.html";
  } else {
    alert("Username atau password salah");
  }
}

// proteksi dashboard
if (window.location.pathname.includes("dashboard.html")) {
  if (localStorage.getItem("login") !== "true") {
    window.location.href = "index.html";
  }
}

function logout() {
  localStorage.removeItem("login");
  window.location.href = "index.html";
}
