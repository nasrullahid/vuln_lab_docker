
Vulnerable Web Lab - Docker Compose
Services:
 - db (MySQL 5.7) exposed on 3307
 - web (PHP 8.1 Apache) exposed on 8080
 - phpmyadmin on 8081

Usage:
  cd vuln_lab_docker
  docker compose up --build -d

Access:
  Web app: http://localhost:8080/
  phpMyAdmin: http://localhost:8081/ (user=root password=rootpass)

Notes:
 - This environment intentionally contains vulnerabilities for training.
 - Do NOT expose to public internet without isolation.
