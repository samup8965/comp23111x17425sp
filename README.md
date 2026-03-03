# Employee Management System

A full-stack employee management system built in PHP and MySQL for a hypothetical distribution company. The application allows administrators to manage employee records, process promotions, track birthdays, and maintain GDPR-compliant audit logs.

This project was developed as part of a university database module and achieved a mark of **87%**. It demonstrates strong understanding of server-side development, relational database design, and HTTP request handling without relying on modern frameworks.

---

## Overview

The system was designed to simulate real business requirements within a distribution company. It provides a structured way to manage employee data while handling authentication, validation, and dynamic filtering.

### Key Goals

- Build a fully functional CRUD application using raw PHP  
- Design and implement a normalized relational database  
- Handle complex SQL queries with dynamic filtering  
- Maintain user session state across requests  
- Apply secure development practices (e.g., SQL injection prevention)  

---

## Features

### Employee Directory

- Search employees by:
  - Name  
  - Department  
  - Job title  
- Apply additional filters:
  - Start date  
  - Location  
- Maintains filter state across page reloads using GET parameters  

---

### CRUD Operations

- Create new employee records  
- View employee details  
- Update employee information  
- Delete employees (with proper validation and logging)  

---

### Promotion Processing

- Process promotions with automatic salary recalculation  
- Business logic applied server-side  
- Updates reflected immediately in employee records  

---

### Birthday Tracking

- Identifies upcoming employee birthdays  
- Designed to support the CEO’s card initiative  

---

### GDPR-Compliant Audit Logging

- Logs contract terminations  
- Stores relevant termination details  

---

## Tech Stack

- **Backend:** PHP  
- **Database:** MySQL  
- **Frontend:** HTML, CSS  
- **Architecture:** Server-rendered multi-page application  

No external frameworks were used. All routing, validation, session handling, and database interactions were implemented manually to demonstrate understanding of core web development principles.

---

## Database Design

The database schema was designed with normalization and relational integrity in mind:

- Foreign key constraints  
- Proper indexing  
- Structured relationships between employees, departments, and audit records  
- Efficient SQL JOIN queries for multi-criteria search functionality  

Dynamic SQL queries were constructed safely using input sanitization to prevent SQL injection.
