# Proyecto Docker PHP + MySQL

## Descripción:

**El proyecto consiste en una aplicación web PHP de notas rápidas conectada a una base de datos MySQL utilizando Docker.**

La arquitectura está separada en dos contenedores:

| Contenedor      | Función               |
| --------------- | --------------------- |
| php_container   | Servidor Apache + PHP |
| mysql_container | Base de datos MySQL   |

Ambos contenedores se comunican mediante la red interna de Docker Compose.

## Archivos principales

### Dockerfile

Contiene la configuración de PHP y Apache.
'''

    FROM php:8.2-apache
    
    RUN docker-php-ext-install mysqli
    
    COPY . /var/www/html/
'''
### docker-compose.yml

Define ambos contenedores y la comunicación entre ellos.

'''
version: '3.9'

    services:

    web:
    build: .
    container_name: php_container

        ports:
        - "8080:80"

        volumes:
        - .:/var/www/html

        depends_on:
        - db

    db:
    image: mysql:8.0
    container_name: mysql_container

        restart: always

        environment:
        MYSQL_DATABASE: notas_db
        MYSQL_USER: usuario
        MYSQL_PASSWORD: password
        MYSQL_ROOT_PASSWORD: 1394

        ports:
        - "3307:3306"

        volumes:
        - mysql_data:/var/lib/mysql

    volumes:
    mysql_data:

'''

## Cómo levantar los contenedores?

Abrir una terminal dentro de la carpeta del proyecto y ejecutar:

'''
    
    docker compose up --build
'''

## Cómo acceder a la aplicación?

Desde el navegador: (http://localhost:8080)

## Cómo conectarse a la base de datos?

Desde MySQL Workbench:
| Campo | Valor |
| ---------- | --------- |
| Host | 127.0.0.1 |
| Puerto | 3307 |
| Usuario | usuario |
| Contraseña | password |

Base de datos: 'notas_db'
Tabla: 'notas'

## Cómo detener los contenedores?

'''
    
    docker compose down
'''
