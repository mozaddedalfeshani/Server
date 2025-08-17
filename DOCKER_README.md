# 🐳 Docker Setup for PHP Authentication API

This document explains how to run your PHP Authentication API using Docker.

## 📋 Prerequisites

- Docker
- Docker Compose

## 🚀 Quick Start

### 1. Build and Run with Docker Compose (Recommended)

```bash
# Build and start all services
docker-compose up --build

# Run in background
docker-compose up -d --build

# View logs
docker-compose logs -f

# Stop services
docker-compose down
```

### 2. Manual Docker Build

```bash
# Build the image
docker build -t php-auth-api .

# Run the container
docker run -p 8080:80 php-auth-api
```

## 🌐 Access Points

- **API Server**: http://localhost:8080
- **Database**: localhost:5432
  - **Username**: postgres
  - **Password**: password
  - **Database**: auth_db

## 📁 Docker Files

### `Dockerfile`
- **Base Image**: PHP 8.4-FPM Alpine
- **Web Server**: Nginx
- **Process Manager**: Supervisor
- **Extensions**: PDO PostgreSQL

### `docker-compose.yml`
- **App Service**: PHP + Nginx
- **Database Service**: PostgreSQL 15
- **Port Mapping**: 8080:80 (app), 5432:5432 (db)
- **Volume Mounting**: .env file for configuration

### `.dockerignore`
- Excludes unnecessary files from build context
- Improves build performance
- Reduces image size

## 🔧 Configuration

### Environment Variables
The Docker setup uses these environment variables:

```bash
# Database
DATABASE_URL=postgresql://postgres:password@db:5432/auth_db

# Server
SERVER_PORT=80
SERVER_HOST=0.0.0.0

# PHP
PHP_TIMEZONE=UTC
PHP_DISPLAY_ERRORS=0
```

### Database Connection
- **Host**: `db` (Docker service name)
- **Port**: `5432`
- **Database**: `auth_db`
- **User**: `postgres`
- **Password**: `password`

## 🧪 Testing Docker Setup

### 1. Test API Information
```bash
curl http://localhost:8080/
```

### 2. Test Database Connection
```bash
curl http://localhost:8080/api/db.php
```

### 3. Test User Registration
```bash
curl -X POST http://localhost:8080/api/signup.php \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@docker.com","pass":"password123"}'
```

### 4. Test User Authentication
```bash
curl -X POST http://localhost:8080/api/signin.php \
  -H "Content-Type: application/json" \
  -d '{"email":"test@docker.com","pass":"password123"}'
```

### 5. Test Users List
```bash
curl http://localhost:8080/api/users.php
```

## 🛠️ Development vs Production

### Development
- Uses local `.env` file
- Exposes all ports
- Shows PHP errors
- Hot reloading

### Production
- Uses `.env.docker` file
- Minimal port exposure
- Error logging only
- Optimized performance

## 🔍 Troubleshooting

### Common Issues

1. **Port Already in Use**
   ```bash
   # Change ports in docker-compose.yml
   ports:
     - "8081:80"  # Use different host port
   ```

2. **Database Connection Failed**
   ```bash
   # Check if database is running
   docker-compose ps
   
   # View database logs
   docker-compose logs db
   ```

3. **Permission Issues**
   ```bash
   # Fix file permissions
   docker-compose exec app chown -R www-data:www-data /var/www/html
   ```

### Useful Commands

```bash
# View running containers
docker ps

# View container logs
docker logs <container_id>

# Access container shell
docker exec -it <container_id> sh

# Rebuild without cache
docker-compose build --no-cache

# Remove all containers and volumes
docker-compose down -v
```

## 📊 Performance

### Resource Usage
- **Memory**: ~100-200MB per container
- **CPU**: Minimal usage
- **Disk**: ~500MB for base image

### Optimization Tips
- Use Alpine Linux base images
- Multi-stage builds for production
- Volume mounting for development
- Health checks for production

## 🔒 Security

### Best Practices
- Non-root user (www-data)
- Minimal exposed ports
- Environment variable injection
- Secure database credentials
- Regular security updates

## 📝 Next Steps

1. **Customize Environment**: Update `.env.docker` for your needs
2. **Add Health Checks**: Implement container health monitoring
3. **Production Deployment**: Use Docker Swarm or Kubernetes
4. **CI/CD Integration**: Automate Docker builds and deployments

---

Your PHP Authentication API is now containerized and ready for deployment! 🎉
