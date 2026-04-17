const express = require('express');
const jwt = require('jsonwebtoken');

const app = express();
app.use(express.json()); // Allows the API to read JSON from Postman

const SECRET_KEY = 'my_super_secret_key'; // Used to create the tokens
const users = []; // Fake database to store registered users
const blacklistedTokens = []; // Fake database to store logged-out tokens

// Middleware function to protect routes
function authenticateToken(req, res, next) {
    const authHeader = req.headers['authorization'];
    const token = authHeader && authHeader.split(' ')[1]; // Extracts token after "Bearer"

    if (!token) return res.status(401).json({ message: "No token provided. Unauthorized." });
    if (blacklistedTokens.includes(token)) return res.status(403).json({ message: "Token has been logged out." });

    jwt.verify(token, SECRET_KEY, (err, user) => {
        if (err) return res.status(403).json({ message: "Invalid token." });
        req.user = user;
        next();
    });
}

// 1. POST - register
app.post('/register', (req, res) => {
    const { email, password } = req.body;
    users.push({ email, password });
    res.status(201).json({ message: "User registered successfully!" });
});

// 2. POST - login
app.post('/login', (req, res) => {
    const { email, password } = req.body;
    const user = users.find(u => u.email === email && u.password === password);

    if (user) {
        // Generate a token valid for 1 hour
        const token = jwt.sign({ email: user.email }, SECRET_KEY, { expiresIn: '1h' });
        res.status(200).json({ message: "Login successful", token: token });
    } else {
        res.status(401).json({ message: "Invalid credentials" });
    }
});

// 3. & 5. GET - protected (Works with token, fails without token)
app.get('/protected', authenticateToken, (req, res) => {
    res.status(200).json({ message: `Welcome to the protected route, ${req.user.email}!` });
});

// 4. POST - logout
app.post('/logout', authenticateToken, (req, res) => {
    const authHeader = req.headers['authorization'];
    const token = authHeader.split(' ')[1];

    blacklistedTokens.push(token); // Add token to blacklist so it can't be used again
    res.status(200).json({ message: "Logged out successfully." });
});

// Start the server
app.listen(3000, () => {
    console.log("Server is running! You can now use Postman at http://localhost:3000");
});