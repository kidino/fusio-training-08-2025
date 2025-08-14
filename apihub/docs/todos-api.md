# Todos API Documentation

This document describes the endpoints and PHP actions for managing todos in the API Hub project.

## Table of Contents
- [Overview](#overview)
- [Authentication](#authentication)
- [Endpoints](#endpoints)
  - [POST /todo](#post-todo)
  - [GET /todo](#get-todo)
  - [PUT /todo/:id](#put-todoid)
- [Database Schema](#database-schema)
- [Actions](#actions)
- [Fusio API Setup Guide](#fusio-api-setup-guide)

---

## Overview
The Todos API allows authenticated users to manage their personal todo items. Each user can create, list, and update their own todos. All endpoints require authentication, and users can only interact with their own data.

## Authentication
All endpoints require the user to be authenticated. The user ID is obtained from the Fusio context and used to scope all operations to the current user.

## Endpoints

### POST /todo
- **Description:** Create a new todo item for the authenticated user.
- **Request Body:**
  ```json
  {
    "task": "string"
  }
  ```
- **Response:**
  - `201 Created`
  ```json
  {
    "success": true,
    "id": 1,
    "data": {
      "task": "string",
      "status": 0,
      "user_id": 1,
      "created_at": "YYYY-MM-DD HH:MM:SS",
      "completed_at": null
    }
  }
  ```
- **Action:** `actions/add-todo.php`

---

### GET /todo
- **Description:** List all todo items for the authenticated user.
- **Response:**
  - `200 OK`
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "task": "string",
        "status": 0,
        "user_id": 1,
        "created_at": "YYYY-MM-DD HH:MM:SS",
        "completed_at": null
      },
      ...
    ]
  }
  ```
- **Action:** `actions/list-todos.php`

---

### PUT /todo/:id
- **Description:** Toggle the completion status of a todo item (completed/uncompleted) and update its timestamp. Only the owner can update their todos.
- **Request Parameter:**
  - `id` (integer): The ID of the todo item to update.
- **Response:**
  - `200 OK`
  ```json
  {
    "success": true,
    "id": 1,
    "status": 1,
    "completed_at": "YYYY-MM-DD HH:MM:SS"
  }
  ```
- **Action:** `actions/update-todo.php`

---

## Database Schema

```
CREATE TABLE `todos` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `task` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_general_ci',
    `status` INT NOT NULL DEFAULT '0',
    `user_id` INT NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT (now()),
    `completed_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB;
```

---

## Actions

### add-todo.php
- Creates a new todo for the authenticated user.
- Validates that the `task` field is provided.
- Sets `status` to 0 (uncompleted) and `completed_at` to null.

### list-todos.php
- Lists all todos for the authenticated user, ordered by creation date (descending).

### update-todo.php
- Toggles the `status` field between 0 (uncompleted) and 1 (completed).
- Updates the `completed_at` timestamp when marking as completed, sets to null when marking as uncompleted.
- Ensures only the owner can update their todo item.

---

## Fusio API Setup Guide

This section explains how to create the `/todo` and `/todo/:id` APIs in Fusio and link them to the PHP actions.

### Step 1: Create Actions
1. Go to **Actions** in the Fusio backend.
2. Click **Add Action** and fill in:
   - **Name:** e.g. `list-todos`, `add-todo`, `update-todo`
   - **Processor Class:** Select `PHP Processor`
   - **File:** Enter the path to your PHP file, e.g. `list-todos.php`, `add-todo.php`, `update-todo.php`

### Step 2: Add Operations (API Endpoints)
1. Go to **Operations** and click **Add Operation**.
2. Fill in the following for each endpoint:

#### GET /todo
- **Name:** `todo.listing`
- **Public:** Uncheck (make it private, requires JWT authentication)
- **Path:** `/todo`
- **Protocol:** GET
- **Action:** Select `list-todos`
- **Input:** Select `Passthru` (if available)

#### POST /todo
- **Name:** `todo.create`
- **Public:** Uncheck
- **Path:** `/todo`
- **Protocol:** POST
- **Action:** Select `add-todo`
- **Input:** Select `Passthru` to allow data to come in

#### PUT /todo/:id
- **Name:** `todo.update`
- **Public:** Uncheck
- **Path:** `/todo/:id`
- **Protocol:** PUT
- **Action:** Select `update-todo`
- **Input:** Select `Passthru`

### Step 3: Configure Schema (Optional)
You can define request and response schemas for validation and documentation in the Fusio backend under **Schemas**. For example:
- **POST /todo** request schema: `{ "task": "string" }`
- **PUT /todo/:id** request schema: `{}` (no body required for toggle)

### Step 4: Test the API
Use tools like Postman, curl, or Fusio's API documentation to test the endpoints:
- Create a todo: `POST /todo` with `{ "task": "Buy milk" }`
- List todos: `GET /todo`
- Toggle status: `PUT /todo/1`

### Step 5: Secure Your API
Make sure only authenticated users can access these endpoints. Fusio handles user context automatically in your PHP actions.

---

## Notes
- All actions use `$context->getUser()->getId()` to scope data to the current user.
- Error responses are returned for missing data, unauthorized access, or not found records.

---

For further details, see the respective PHP action files in the `actions/` directory.
