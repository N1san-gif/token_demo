<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
<h1>Login</h1>

<form id="loginForm">
    <input type="email" id="email" placeholder="Email" required><br>
    <input type="password" id="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>

<p>No account? <a href="/register">Register</a></p>

<script>
document.getElementById('loginForm').addEventListener('submit', async e => {
    e.preventDefault();

    const res = await fetch('/api/login', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
            email: email.value,
            password: password.value
        })
    });

    const data = await res.json();

    if (res.ok) {
        localStorage.setItem('token', data.token);
        location = '/hello';
    } else {
        alert(JSON.stringify(data));
    }
});
</script>
</body>
</html>
<?php /**PATH C:\xammp\htdocs\token-auth-demo\resources\views/auth/login.blade.php ENDPATH**/ ?>