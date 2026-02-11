# PHP 5.6 All-In-One Docker Image

Legacy **PHP 5.6 + Apache + MySQL + Memcached** development environment bundled into a single Docker container.

Designed for running and maintaining old PHP 5.6 applications locally without polluting your system.

---

## 📦 What’s Included

* PHP 5.6
* Apache
* MySQL Server
* Memcached
* Supervisor (runs all services together)
* mysqli, PDO, mbstring, soap, gettext
* memcached PHP extension

---

## 🐳 Docker Hub

Image available at:

```
khanamaan/php56-all-in-one
```

Available tags:

* `1.0.0`
* `latest`

---

# 🚀 Quick Start (Recommended)

## 1️⃣ Pull the Image

```bash
docker pull khanamaan/php56-all-in-one:latest
```

---

## 2️⃣ Run With App + Persistent MySQL

From your project directory (where `app/` exists):

```bash
docker run -d \
  --name php56-app \
  -p 8080:80 \
  -v $(pwd)/app:/var/www/html \
  -v php56-mysql-data:/var/lib/mysql \
  --privileged \
  khanamaan/php56-all-in-one:latest
```

Then open:

```
http://localhost:8080
```

---

# 📁 Expected Project Structure

```
project-folder/
│
├── app/
│   ├── index.php
│   └── ...
```

Your `app/` folder is mounted to:

```
/var/www/html
```

---

# 🗄 MySQL Configuration

Inside the container:

* Host: `127.0.0.1`
* Database: `app_database`
* Username: `app_user`
* Password: `app_password`
* Port: `3306` (internal only)

Example PHP connection:

```php
$mysqli = new mysqli("127.0.0.1", "app_user", "app_password", "app_database");
```

---

# 🧠 Memcached Configuration

```php
$mem = new Memcached();
$mem->addServer("127.0.0.1", 11211);
```

Memcached runs internally only (not exposed to host).

---

# 🗂 Using Docker Compose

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

Run:

```bash
docker-compose up -d
```

---

# 🔁 Changing the Port

To run on port `8888` instead of `8080`:

```bash
-p 8888:80
```

Example:

```bash
docker run -p 8888:80 ...
```

---

# 🗑 Removing the Container

```bash
docker rm -f php56-app
```

Database data will remain because it is stored in the named volume:

```
php56-mysql-data
```
