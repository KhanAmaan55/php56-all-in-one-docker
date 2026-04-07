# PHP 5.6 All-In-One Docker Image

Legacy **PHP 5.6 + Apache + MySQL + Memcached** development environment bundled into a single Docker container.

Designed for running and maintaining old PHP 5.6 applications locally without polluting your system.

---

## Overview

This image provides a complete legacy PHP 5.6 stack in a single container, making it easy to run older applications without installing outdated dependencies on your host machine.

---

## Included Components

* PHP 5.6
* Apache
* MySQL Server
* Memcached
* Supervisor (manages all services)
* PHP extensions: mysqli, PDO, mbstring, soap, gettext
* memcached PHP extension

---

## Docker Hub

Image:

```
khanamaan/php56-all-in-one
```

Tags:

* `latest`
* `1.0.0`

---

## Running the Container

* [Method 1: Using Prebuilt Docker Image](#method-1-using-prebuilt-docker-image)
* [Method 2: Using Docker Compose (Prebuilt Image)](#method-2-using-docker-compose-prebuilt-image)
* [Method 3: Clone Repository and Build Locally](#method-3-clone-repository-and-build-locally)

---

### Method 1: Using Prebuilt Docker Image

#### Pull the image

```bash
docker pull khanamaan/php56-all-in-one:latest
```

#### Run the container

```bash
docker run -d \
  --name php56-app \
  -p 8080:80 \
  -v $(pwd)/app:/var/www/html \
  -v php56-mysql-data:/var/lib/mysql \
  --privileged \
  khanamaan/php56-all-in-one:latest
```

Access the application:

```
http://localhost:8080
```

#### Stop and remove container

Stop the container:

```bash
docker stop php56-app
```

Remove the container:

```bash
docker rm php56-app
```

Or do both in one command:

```bash
docker rm -f php56-app
```

---

### Method 2: Using Docker Compose (Prebuilt Image)

Example `docker-compose.yml`:

```yaml
services:
  php56-all-in-one:
    image: khanamaan/php56-all-in-one:latest
    container_name: php56-all-in-one
    ports:
      - "8080:80"
    volumes:
      - ./app:/var/www/html
      - mysql-data:/var/lib/mysql
    privileged: true

volumes:
  mysql-data:
```

#### Start services

```bash
docker-compose up -d
```

#### Stop services

```bash
docker-compose down
```

This will stop and remove the container while preserving the named volume (`mysql-data`).

---

### Method 3: Clone Repository and Build Locally

#### Clone the repository

```bash
git clone https://github.com/KhanAmaan55/php56-all-in-one-docker.git
cd php56-all-in-one-docker
```

#### Start services

Run the following command in the same directory where `docker-compose.yml` exists:

```bash
docker-compose up -d
```

This will:

* Build the image locally
* Start the container
* Mount the `app/` directory
* Create a persistent MySQL volume

#### Stop services

```bash
docker-compose down
```

> Note: Always run Docker Compose commands from the directory containing the `docker-compose.yml` file.

---

## Project Structure

```
project-folder/
├── app/
│   ├── index.php
│   └── ...
```

The `app/` directory is mounted to:

```
/var/www/html
```

---

## MySQL Configuration

Inside the container:

* Host: `127.0.0.1`
* Database: `app_database`
* Username: `app_user`
* Password: `app_password`
* Port: `3306` (internal only)

Example:

```php
$mysqli = new mysqli("127.0.0.1", "app_user", "app_password", "app_database");
```

---

## Memcached Configuration

```php
$mem = new Memcached();
$mem->addServer("127.0.0.1", 11211);
```

Memcached is available internally within the container.

---

## Changing the Port

To expose the service on a different port (e.g., 8888):

```bash
-p 8888:80
```

---

## Data Persistence

MySQL data is stored in a Docker named volume:

```
php56-mysql-data
```

This ensures your database is preserved even if the container is removed.

---

## Notes

* This image is designed for running legacy PHP 5.6 applications that depend on older stacks (Apache, MySQL, Memcached) in a consistent and isolated environment.
* Use this environment for maintaining or migrating legacy applications.
