# Using this project in GitHub Codespaces

## Do I need to install Docker?

No. GitHub Codespaces runs the containers on its managed remote host. When you
create a Codespace, it reads [`.devcontainer/devcontainer.json`](.devcontainer/devcontainer.json)
and [`.devcontainer/docker-compose.yml`](.devcontainer/docker-compose.yml), then
downloads the PHP and phpMyAdmin images automatically if they are not already
cached. You do not need to install Docker or the Docker CLI on your computer or
inside the PHP container.

The PHP container stays running, and Compose starts phpMyAdmin. Laravel itself
is started separately with Artisan (see below).

## Create and open a Codespace

1. Push the `.devcontainer` directory to GitHub.
2. On the repository page, choose **Code → Codespaces → Create codespace**.
3. Wait for the container setup. The first creation can take longer while images
   are downloaded. Ports `8000` and `8081` are forwarded by the configuration.

If you change the devcontainer files later, rebuild the Codespace using the
Command Palette's **Codespaces: Rebuild Container** command.

## Important: Laravel project creation

The current `postCreateCommand` tries to run `composer create-project` in the
repository root if it cannot find an existing Laravel app. This repository
already has files in that root, so Composer may reject creating a project
there. If Codespace creation reports a `create-project` error, the containers
may have built successfully but the post-create setup did not.

To proceed, use a repository that already contains a Laravel app at its root,
or update the post-create command to create the app in a subdirectory and
configure the workspace to use that directory.

## Configure the database

The root `.env` file contains placeholders and is ignored by Git. A local
`.env` is not uploaded when a Codespace is created, so configure the database
values inside the Codespace as well. Never commit real database credentials.

For Laravel, set these values in the app's `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=your-cloud-db-host.example.com
DB_PORT=15004
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

For phpMyAdmin, use Sabay's **External Connection** hostname, not the internal
RunApp hostname ending in `.mysql.sabay.com`. Find the external hostname in the
Sabay database page under **External Connection → Command Line**: copy only the
hostname after `-h` (without the command flags).

Set that hostname and port in the root `.env` file in the Codespace:

```dotenv
CLOUD_DB_HOST=your-external-hostname-from-sabay
CLOUD_DB_PORT=15004
```

Replace the example hostname with the exact external hostname from Sabay. The
root `.env` is ignored by Git and is not included in a new Codespace, so set
these values in each Codespace. Recreate phpMyAdmin so it picks up the values:

```bash
docker compose -f .devcontainer/docker-compose.yml up -d --force-recreate phpmyadmin
```

Open the forwarded **8081** port. With `PMA_HOST` and `PMA_PORT` configured,
phpMyAdmin connects to the external host on port `15004`; log in with your
database username and password. Do not commit credentials. Allow inbound
connections from Codespaces in Sabay's database firewall and configure TLS if
the provider requires it.

## Run a standalone PHP file

Laravel is not required to connect from PHP. Create a file such as
`db-check.php` in the Codespace:

```php
<?php

$host = getenv('DB_HOST');
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE');
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');

if (!$host || !$database || !$username) {
    fwrite(STDERR, "Set DB_HOST, DB_DATABASE, and DB_USERNAME first.\n");
    exit(1);
}

$dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "Connected to {$database}\n";
} catch (PDOException $exception) {
    fwrite(STDERR, "Connection failed: {$exception->getMessage()}\n");
    exit(1);
}
```

In the terminal, set the values for this shell session and run the file:

```bash
export DB_HOST='your-cloud-db-host.example.com'
export DB_PORT='3306'
export DB_DATABASE='your_database_name'
export DB_USERNAME='your_db_username'
export DB_PASSWORD='your_db_password'
php db-check.php
```

Check that the `pdo_mysql` extension is available with
`php -m | grep -i pdo_mysql`. If it is missing, the PHP container needs that
extension enabled. The cloud database must also allow connections from
Codespaces.

## Start the Laravel app

In the Codespace terminal, from the Laravel app directory, run:

```bash
php artisan config:clear
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8000
```

Open the forwarded **8000** port for Laravel and **8081** for phpMyAdmin. Log in
to phpMyAdmin with your cloud database host, username, and password.
