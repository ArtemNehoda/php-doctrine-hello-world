# PHP Doctrine Hello World App

PHP Doctrine Hello World app.

## Quick Start

The easiest way to run this application is using Docker. This method requires no PHP or MySQL installation on your machine.

### 1. Create a `.env` file

```bash
cp .env.example .env
```

### 2. Start the Application

```bash
cd php
docker-compose up -d
```

### 3. Access the Application

```
http://localhost:8080
```

## Testing

### Running Tests

```bash
# Run all tests
composer test
# Or: vendor/bin/codecept run

# Run unit tests only
composer test:unit
# Or: vendor/bin/codecept run unit
```
