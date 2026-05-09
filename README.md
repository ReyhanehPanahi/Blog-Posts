# Blog Posts API

A RESTful Blog Posts API built with Laravel 11 and Elasticsearch.

This project demonstrates:

- Full-text search using Elasticsearch
- API authentication using Laravel Sanctum
- Request validation with Form Requests
- API Resources for response formatting
- Observer-based Elasticsearch synchronization

<br><br>

## Tech Stack

- PHP 8.2+
- Laravel 11
- MySQL
- Elasticsearch 8+
- Laravel Sanctum

<br><br>

## Project Architecture

- Controllers: Handle HTTP requests and responses
- Services: Contain business logic and Elasticsearch operations
- Requests: Handle request validation
- Resources: Standardize API response structure
- Observers: Synchronize database changes with Elasticsearch
- Elasticsearch: Provide full-text search capabilities
<br><br>

## Search Architecture

### Elasticsearch Synchronization

`PostObserver` automatically synchronizes Elasticsearch after post creation, update, and deletion.

### Reindex Command

A custom Artisan command is available for rebuilding the Elasticsearch index from database records.

```bash
php artisan app:reindex-posts
```

This is useful when:

- Elasticsearch data is lost
- Mapping changes

<br><br>

## Requirements

Before starting, install:

- PHP 8.2+
- Composer
- MySQL
- Elasticsearch 8+
- Git

<br><br>

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/ReyhanehPanahi/Blog-Posts.git
```

### 2. Install Composer Dependencies

```bash
composer install
```

### 3. Create Environment File
```bash
cp .env.example .env
```

### 4. Configure the Environment

Open the .env file and configure the following settings:

```bash
APP_NAME="Blog Posts"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_Posts
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=127.0.0.1

ELASTIC_HOST=localhost:9200
```

Generate application key:

```bash
php artisan key:generate
```

### 5. Seed Database

```bash
php artisan migrate --seed
```

Running this command will create a test user for authentication and 5000 fake posts in the database tables.

<br><br>

## Elasticsearch Setup

### 1. Install Elasticsearch

Download and unzip **Elasticsearch 8.13.4** from:

https://www.elastic.co/downloads/past-releases/elasticsearch-8-13-4

Go to ES installation path for example *C:\elasticsearch-8.13.4\bin*.
### 2. Start Elasticsearch
```bash
elasticsearch.bat
```
Elasticsearch should run on:
```text
http://localhost:9200
```
### 3. Create Elasticsearch Index
Run:
```bash
php artisan app:reindex-posts
```

This command will index all database posts into Elasticsearch.

<br><br>

## Run Laravel Project

Start local server:

```bash
php artisan serve
```

Project URL:

```bash
http://127.0.0.1:8000
```

<br><br>

## API Endpoints

**Authentication:**

| Method | Endpoint         | Description |
| ------ | ---------------- | ----------- |
| POST   | /api/auth/login  | Login       |
| POST   | /api/auth/logout | Logout      |


**Posts:**

| Method | Endpoint          | Description  |
| ------ | ----------------- | ------------ |
| GET    | /api/posts        | List posts   |
| POST   | /api/posts        | Create post  |
| GET    | /api/posts/{id}   | Show post    |
| PUT    | /api/posts/{id}   | Update post  |
| DELETE | /api/posts/{id}   | Delete post  |
| GET    | /api/posts/search | Search posts |


Example of search endpoint:

```http
GET /api/posts/search?q=laravel&category=tech&page=1&per_page=10
```

<br><br>

## Postman Collection

The project includes a Postman collection file:

> BlogPosts_postman.json

Import it into Postman to test all endpoints.

<br><br>

---

### Author
Reyhaneh Panahi