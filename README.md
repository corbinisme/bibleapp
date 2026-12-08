# Bible database configuration

Outside DDEV, create `bible/.env` with the database connection settings:

```ini
dbhost='localhost';
dbuser='your_database_user';
dbpass='your_database_password';
dbname='your_database_name';
bibleforge_dbname='your_bibleforge_database_name';
dbport=3308;
```

The file is parsed as PHP INI syntax. Keep it private and out of version control.
Set `bibleforge_dbname` to the database containing the imported BibleForge
tables. Both database connections use `dbport` (default 3308). For a local
MySQL server accessed over TCP, use `127.0.0.1` rather than `localhost`, since
MySQL may use a Unix socket for `localhost` and ignore the port.
The included `.htaccess` blocks HTTP access on Apache when overrides are enabled;
other web servers must be configured to deny access to `.env` files.
DDEV uses its separate connection settings instead.
If a connection fails, the response shows the MySQL error code without the
connection details. Error display is currently enabled for troubleshooting;
disable `display_errors` in `conn.php` after debugging, and keep `log_errors`
enabled in production.
Import the English verses, original-language words, and both lexicons into the
BibleForge database. The same database user must have read access to it and to
the existing database's `books` table. DDEV expects the new database to be named
`bible`; the existing database remains `db`.

The `#` button enables word links; select a linked word to open its lexicon
entry in a dismissible dialog. Greek entries also show explicitly
cross-referenced Hebrew entries when available; these references do not
necessarily indicate exact translations. `°` marks an original word without an
English word. BibleForge's verse 0 and verse 255 records are displayed as
titles and notes, respectively.

To run the Bible and security regression tests, start DDEV, import both Bible
databases, and set `BIBLE_TEST_BASE_URL` to the local project URL:

```sh
BIBLE_TEST_BASE_URL=https://onebodyonespirit.ddev.site python3 -m unittest discover -s bible/tests -p '*_test.py'
node --test bible/tests/lexicon-ui.test.js
```
