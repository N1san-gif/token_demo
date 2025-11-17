<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hello</title>
</head>
<body>

<h1>Hello page</h1>
<p id="user"></p>

<button id="logout">Logout</button>

<script>
async function loadUser() {
    const token = localStorage.getItem('token');

    const res = await fetch('/api/user', {
        headers: {'Authorization': 'Bearer ' + token}
    });

    if (!res.ok) return location = '/login';

    const user = await res.json();
    document.getElementById('user').innerText = `Logged in as ${user.email}`;
}

document.getElementById('logout').onclick = async () => {
    const token = localStorage.getItem('token');

    await fetch('/api/logout', {
        method: 'POST',
        headers: {'Authorization': 'Bearer ' + token}
    });

    localStorage.removeItem('token');
    location = '/login';
};

loadUser();
</script>
</body>
</html>
<?php /**PATH C:\xammp\htdocs\token-auth-demo\resources\views/hello.blade.php ENDPATH**/ ?>