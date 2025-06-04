const express = require('express');
// const mysql = require('mysql2');
const mysql = require('mysql2/promise');
const { getFirstResult } = require('./helper');
const app = express();
const port = 3000;

const livereload = require('livereload');
const connectLivereload = require('connect-livereload');

const liveReloadServer = livereload.createServer();
liveReloadServer.watch(__dirname + "/public");
liveReloadServer.watch(__dirname + "/views");
app.use(connectLivereload());

app.use(express.static('public'));
app.set('view engine', 'ejs');

app.use((req, res, next) => {
    if (req.headers['x-forwarded-proto'] !== 'https') {
      // Redirect ke versi HTTPS
      return res.redirect('https://' + req.headers.host + req.url);
    }
    next();
  });



// Koneksi ke database
/*const connection = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: 'mysql', // sesuaikan jika ada password
    database: 'llm_db' // ganti dengan nama database Anda
});

connection.connect((err) => {
    if (err) throw err;
    console.log('Connected to MySQL database!');
});
*/

const config = {
    host: 'localhost',
    user: 'root',
    password: 'mysql',
    database: 'llm_db',
    port: 3306, // default MySQL port
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
};

// Refresh browser saat file berubah
liveReloadServer.server.once("connection", () => {
    setTimeout(() => {
      liveReloadServer.refresh("/");
    }, 100);
  });

  app.get('/', async (req, res) => {
    try {
        const connection = await mysql.createConnection(config);

        const [servicesResults] = await connection.execute("SELECT * FROM services where active=1 ORDER BY `sort` ASC");

        const [aboutResults] = await connection.execute("SELECT * FROM general_table WHERE `group`='about'");
        const aboutUs = {
            title: aboutResults.find(item => item.code === 'title')?.name || 'Title About Us',
            description: aboutResults.find(item => item.code === 'body')?.name || 'This is a sample about us page.',
        };

        const [videoResults] = await connection.execute("SELECT * FROM general_table WHERE `group`='video'");

        const results = {
            services: servicesResults,
            about: aboutUs,
            video: videoResults.find(item => item.code === 'video')?.name
        }
        console.log(results);
        res.render('home', results);
        await connection.end();

    } catch (err) {
        console.error(err);
        res.status(500).send('Database error');
    }
});

// app.get('/', (req, res) => {
//     connection.query("SELECT * FROM general_table WHERE `group`='about'", (err, results) => {
//         if (err) throw err;

//         const aboutUs = {
//             title: results.find(item => item.code === 'title')?.name || 'Title About Us',
//             description: results.find(item => item.code === 'body')?.name || 'This is a sample about us page.',
//         };
//         res.render('home', { about: aboutUs });
//     });
// });

// Start server
app.listen(port, () => {
  console.log(`Server running at http://localhost:${port}`);
});
