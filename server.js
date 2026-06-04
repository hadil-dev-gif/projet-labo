const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
require('dotenv').config();

const app = express();
app.use(express.json());
app.use(cors());

// الاتصال بـ MySQL
const db = mysql.createConnection({
  host: process.env.DB_HOST,
  user: process.env.DB_USER,
  password: process.env.DB_PASSWORD,
  database: process.env.DB_NAME
});

db.connect((err) => {
  if (err) {
    console.log('❌ خطأ في الاتصال بـ MySQL:', err.message);
    return;
  }
  console.log('✅ تم الاتصال بـ MySQL بنجاح!');
});

app.get('/', (req, res) => {
  res.json({ message: '🚀 Server is running!' });
});

app.listen(process.env.PORT, () => {
  console.log(`✅ Server running on port ${process.env.PORT}`);
});