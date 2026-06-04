const express = require('express');
const app = express();

app.use(express.urlencoded({ extended: true })); // باش نقراو form data

// صفحة الفورم
app.get('/', (req, res) => {
  res.send(`
    <h2>Login Form</h2>
    <form method="POST" action="/login">
      <input type="email" name="email" placeholder="Email" required />
      <br><br>
      <input type="password" name="password" placeholder="Password" required />
      <br><br>
      <button type="submit">Send</button>
    </form>
  `);
});

// استقبال البيانات
app.post("/login", (req, res) => {
  const email = req.body.email;
  const password = req.body.password;

  // مثال بسيط (مؤقت)
  if (email === "test@gmail.com" && password === "1234") {
    res.send("✅ Login success");
  } else {
    res.send("❌ Email ou mot de passe incorrect");
  }
});
const mongoose = require("mongoose");

mongoose.connect("mongodb://127.0.0.1:27017/monSite")
.then(() => console.log("MongoDB connecté"))
.catch(err => console.log(err));