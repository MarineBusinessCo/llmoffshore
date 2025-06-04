const mysql = require('mysql');

const connection = mysql.createConnection({
    host: 'localhost',      // ganti sesuai host MySQL Anda
    user: 'root',           // ganti sesuai user MySQL Anda
    password: '',           // ganti sesuai password MySQL Anda
    database: 'equita'      // ganti sesuai nama database Anda
});

connection.connect((err) => {
    if (err) {
        console.error('MySQL connection error:', err.stack);
        return;
    }
    console.log('Connected to MySQL as id', connection.threadId);
});

module.exports = connection;
