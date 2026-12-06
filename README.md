# Laravel Filament Project & Task Manager

A project and task management application built with Laravel and Filament, featuring role-based access control (`admin`, `manager`, `member`) and model policies.

## Features

- Filament admin panel (`/admin`) with authentication
- Role-based access control (`admin`, `manager`, `member`)
- Laravel Policies governing project and task creation, updates, and deletion
- `Project` and `Task` CRUD resources with relationships (`manager`, `project`, `assignee`)
- Database seeder with demo accounts across all three roles

## Role Permissions Summary

| Role | Projects | Tasks |
| :--- | :--- | :--- |
| **Admin** | View, create, update, delete | View, create, update, delete |
| **Manager** | View, create, update own projects | View, create, update, delete |
| **Member** | View projects | View and update assigned tasks |

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed