# LTW (Linguagens e Tecnologias Web) 2022/2023

> This repository contains the practical assignments for the **`Web Languages and Technologies (LTW)`** course in the **`Bachelor in Informatics and Computing Engineering (LEIC)`** at **`FEUP (Faculdade de Engenharia da Universidade do Porto)`**, academic year 2022/2023.
>
> **`Ticket Manager`** is a web-based ticket management system that allows users to create, manage, and track support tickets. The application supports three user roles with different permissions:
> - **Admin**: Full access to all features including user management, department management, and statistics
> - **Agent**: Can view and manage assigned tickets, reply to tickets, mark tickets as solved, and access FAQs
> - **Client**: Can create tickets, view their own tickets, reply to tickets, and access FAQs

## Features

- **Ticket Management**: Create, view, edit, assign, and track tickets with priorities and departments
- **User Roles & Authentication**: Secure login system with role-based access control (Admin, Agent, Client)
- **Department Management**: Organize tickets by departments (IT, Finances, Administration, User Support)
- **FAQ System**: Create and share frequently asked questions to help resolve common issues
- **Notifications**: Real-time notifications for ticket assignments, replies, and status changes
- **Ticket Replies & Communication**: Threaded conversations on tickets with support for FAQ references
- **Ticket Status Tracking**: Track ticket states (Submitted, Assigned, Solved, Removed)
- **Hashtag Support**: Tag tickets with hashtags for categorization
- **Statistics Dashboard**: View ticket statistics and metrics
- **User Profile & Settings**: Manage user profiles, change passwords, and configure settings
- **Responsive UI**: Clean, modern interface with sidebar navigation

## Technologies

- **Backend**: PHP 8+
- **Database**: SQLite (proj.db)
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: PHP built-in development server

## Students

* **Alexandre Santos** up202108671
* **Artur Candiani** up201900839 
* **João Moura** up201904881

## Execution

```bash
git clone https://github.com/AlexTrofalealeo/LTW-FEUP.git
cd LTW-FEUP
php -S localhost:9000
```

Then open `http://localhost:9000` in your browser.

## Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | Alexandre | 123 |
| Agent | Taremi | fcp1893 |
| Client | CrisRonaldo | 12345 |

(Or register a new client account via the registration page)

## Project Structure

```
├── actions/          # PHP action handlers (login, ticket operations, user management, etc.)
├── css/              # Stylesheets
├── database/         # Database classes and schema (proj.sql, proj.db)
├── img/              # Images and icons
├── javascript/       # Client-side JavaScript
├── pages/            # PHP page templates
├── templates/        # Reusable template components
├── index.php         # Entry point (redirects to initial page)
└── README.md         # This file
```

## Database Schema

The application uses the following main tables:
- **users**: User accounts with roles (admin, agent, client) and department assignments
- **departments**: Support departments
- **tickets**: Support tickets with title, description, priority, department, and status
- **reply**: Ticket replies/messages with optional FAQ references
- **state**: Ticket state history (Submitted, Assigned, Solved, Removed)
- **faq**: Frequently asked questions
- **hashtags**: Hashtags associated with tickets
- **notifications**: User notifications for ticket events