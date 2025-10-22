<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - ShroomTech</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <style>
    body {
      background: linear-gradient(135deg, #064e3b 0%, #065f46 25%, #047857 50%, #059669 75%, #10b981 100%);
      min-height: 100vh;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    
    .register-container {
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
    
    .form-input, .form-select {
      border: 2px solid #e5e7eb;
      transition: all 0.3s ease;
    }
    
    .form-input:focus, .form-select:focus {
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
  <div class="w-full max-w-md register-container rounded-2xl p-8">
    <!-- Logo -->
    <div class="logo-icon">🍄</div>
    
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Create Account</h2>
    
    <form id="registerForm" class="space-y-4">
      <input type="text" name="First_Name" placeholder="First Name" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500" required>
      <input type="text" name="Middle_Name" placeholder="Middle Name (Optional)" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500">
      <input type="text" name="Last_Name" placeholder="Last Name" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500" required>
      <input type="email" name="Email" placeholder="Email" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500" required>
      <input type="password" name="Password" placeholder="Password" class="w-full p-4 form-input rounded-lg focus:ring-2 focus:ring-green-500" required minlength="8">
      
      <!-- Role Selection -->
      <select name="Role" class="w-full p-4 form-select rounded-lg focus:ring-2 focus:ring-green-500" required>
        <option value="">Select Role</option>
        <option value="admin">Administrator</option>
        <option value="user" selected>User</option>
        <option value="viewer">Viewer</option>
      </select>

      <button type="submit" class="w-full btn-primary text-white p-4 rounded-lg font-semibold text-lg mt-4">
        Register
      </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
      Already have an account? 
      <a href="login" class="link-primary font-semibold hover:underline">Login here</a>
    </p>

    <div id="registerMsg" class="mt-4 text-center text-sm font-medium"></div>
  </div>

  <script>
    document.getElementById("registerForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    let formData = {
      First_Name: this.First_Name.value,
      Middle_Name: this.Middle_Name.value,
      Last_Name: this.Last_Name.value,
      Email: this.Email.value,
      Password: this.Password.value,
      Role: this.Role.value
    };

    let res = await fetch("/admin/register", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(formData)
    });

    let data = await res.json();

    if (data.status === "success") {
      document.getElementById("registerMsg").innerText = "Registration successful! Redirecting...";
      document.getElementById("registerMsg").className = "text-green-600 font-semibold";

      setTimeout(() => {
        window.location.href = "login"; 
      }, 1500);
    } else {
      document.getElementById("registerMsg").innerText = data.message;
      document.getElementById("registerMsg").className = "text-red-600 font-semibold";
    }
  });
  </script>
</body>
</html>