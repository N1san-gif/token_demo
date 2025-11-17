<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>

<h1>Register</h1>

<form id="registerForm">
    <label>Name:</label><br>
    <input type="text" id="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" id="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" id="password" required><br><br>

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="/login">Login</a></p>

<pre id="log" style="color: red; white-space: pre-wrap;"></pre>

<script>
console.log("Register page loaded!");

document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    console.log("Form submitted!");

    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const res = await fetch('/api/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name, email, password })
        });

        console.log("HTTP Status:", res.status);

        const data = await res.json().catch(() => ({}));

        console.log("Response JSON:", data);

        if (res.ok && data.token) {
            localStorage.setItem('token', data.token);
            alert("Registration successful!");
            window.location.href = '/hello';
        } else {
            document.getElementById("log").innerText = JSON.stringify(data, null, 2);
            alert("Registration failed: check log below");
        }

    } catch (err) {
        console.error("Fetch failed:", err);
        document.getElementById("log").innerText = err.toString();
    }
});
</script>

</body>
</html>
<?php /**PATH C:\xammp\htdocs\token-auth-demo\resources\views/auth/register.blade.php ENDPATH**/ ?>