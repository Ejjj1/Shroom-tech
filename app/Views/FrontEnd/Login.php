<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - ShroomTech</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #064e3b 0%, #065f46 25%, #047857 50%, #059669 75%, #10b981 100%);
      min-height: 100vh;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    
    .login-container {
      backdrop-filter: blur(24px);
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #059669, #10b981, #34d399);
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background: linear-gradient(135deg, #047857, #059669, #10b981);
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }
    
    .logo-icon {
      width: 64px;
      height: 64px;
      background: linear-gradient(135deg, #059669, #10b981, #34d399);
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 28px;
      margin: 0 auto 20px auto;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    
    .form-input {
      border: 2px solid #e5e7eb;
      transition: all 0.3s ease;
    }
    
    .form-input:focus {
      border-color: #10b981;
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
      outline: none;
    }
    
    .link-primary {
      color: #059669;
      transition: color 0.2s ease;
    }
    
    .link-primary:hover {
      color: #047857;
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
  <div class="w-full max-w-md login-container rounded-2xl p-8">
    <!-- Logo -->
    <div class="logo-icon">🍄</div>
    
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Login</h2>
    <p class="text-center text-gray-600 mb-6">ShroomTech IoT Farm Monitor</p>
    
    <form id="loginForm" class="space-y-6">
      <div>
        <input type="email" name="Email" placeholder="Email" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500">
      </div>
      
      <div>
        <input type="password" name="Password" placeholder="Password" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500">
      </div>

      <button type="submit" class="w-full btn-primary text-white p-4 rounded-lg font-semibold text-lg">
        Login
      </button>
    </form>


    <div id="loginMsg" class="mt-4 text-center text-sm font-medium"></div>
  </div>

  <script>
    document.getElementById("loginForm").addEventListener("submit", async function(e) {
      e.preventDefault();

      let formData = {
        Email: this.Email.value,
        Password: this.Password.value
      };

      let res = await fetch("/admin/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(formData)
      });

      let data = await res.json();
      document.getElementById("loginMsg").innerText = data.message;
      
      if (data.status === "success") {
        document.getElementById("loginMsg").className = "text-green-600 font-semibold";
        setTimeout(() => window.location.href = "dashboard", 1500);
      } else {
        document.getElementById("loginMsg").className = "text-red-600 font-semibold";
      }
    });
  </script>
</body>
</html>