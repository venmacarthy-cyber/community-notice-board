# Data Dictionary – Community Notice Board System (`cnbs_db`)

## 1. Introduction
The purpose of this data dictionary is to provide a centralized, comprehensive reference for the database structure of the **Community Notice Board System (`cnbs_db`)**. It documents all tables, columns, data types, constraints, and relationships as implemented in phpMyAdmin. This document serves as a technical guide for developers, database administrators, and project stakeholders to ensure data consistency, simplify maintenance, and support future system enhancements.

---

## 2. Database Overview
* **Database Name:** `cnbs_db`
* **Database Management System (DBMS):** MariaDB (Version `10.11.19-MariaDB`) managed via phpMyAdmin (`5.2.3`)
* **Storage Engine & Character Set:** `InnoDB` with `utf8mb4` character set and `utf8mb4_general_ci` collation
* **Database Purpose:** To store, manage, and track community announcements (notices), user accounts, role-based permissions, notice categories, user comments, bookmarks, attachments, notifications, view tracking, system settings, and administrative audit logs.

---

## 3. Naming Conventions
The `cnbs_db` schema follows strict, consistent naming rules across all database objects:
* **Case Style:** All table names and column names use `snake_case` (all lowercase letters with words separated by underscores).
* **Table Names:** Plural nouns are used to represent collections of entities (e.g., `users`, `notices`, `categories`, `comments`, `bookmarks`). Junction/tracking tables use descriptive compound plural names (e.g., `user_notice_views`, `audit_logs`).
* **Primary Keys (PK):** Named using the singular form of the entity followed by `_id` (e.g., `user_id` in `users`, `notice_id` in `notices`, `log_id` in `audit_logs`).
* **Foreign Keys (FK):** Retain the exact column name of the primary key they reference in the parent table (e.g., `user_id` and `notice_id`) to maintain clarity across joins.
* **Timestamps & Booleans:** Timestamp columns end with `_at` (e.g., `created_at`, `uploaded_at`, `viewed_at`), while boolean flags use the `is_` prefix (e.g., `is_read`).

---

## 4. Data Dictionary & 5. Table Attributes

### 4.1 `users`
Stores account details, credentials, roles, and statuses for all system users.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `user_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each registered user. |
| `username` | `varchar` | `50` | — | NOT NULL | *None* | Display or login username of the user. |
| `email` | `varchar` | `100` | — | NOT NULL | *None* | Email address associated with the user account. |
| `password` | `varchar` | `255` | — | NOT NULL | *None* | Hashed password string for user authentication. |
| `role` | `enum` | `'resident'`, `'community_manager'`, `'admin'` | — | NOT NULL | `'resident'` | Access level and role of the user within the system. |
| `status` | `varchar` | `20` | — | NOT NULL | `'active'` | Current account state (e.g., active, suspended). |
| `created_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the user account was created. |

---

### 4.2 `categories`
Stores classification groups used to organize community notices.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `category_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each notice category. |
| `name` | `varchar` | `50` | — | NOT NULL | *None* | Name of the category (e.g., Maintenance, Events, Security, General). |
| `description` | `text` | — | — | NULL | `NULL` | Detailed explanation of what notices belong in this category. |
| `color_code` | `varchar` | `7` | — | NULL | `NULL` | Hexadecimal color code (e.g., `#FF5733`) for UI badge styling. |

---

### 4.3 `notices`
Stores all community announcements published on the notice board.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `notice_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each notice. |
| `title` | `varchar` | `150` | — | NOT NULL | *None* | Headline or title of the notice. |
| `content` | `text` | — | — | NOT NULL | *None* | Full body text of the announcement. |
| `category_id` | `int` | `11` | FK | NOT NULL | *None* | References `categories(category_id)` to classify the notice. |
| `priority` | `enum` | `'High'`, `'Medium'`, `'Low'` | — | NOT NULL | `'Medium'` | Urgency level of the notice. |
| `user_id` | `int` | `11` | FK | NOT NULL | *None* | References `users(user_id)` identifying the author who posted the notice. |
| `expiry_date` | `datetime` | — | — | NULL | `NULL` | Optional date and time when the notice expires. |
| `views` | `int` | `11` | — | NOT NULL | `0` | Total view counter for the notice. |
| `created_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the notice was published. |

---

### 4.4 `attachments`
Stores metadata and file paths for files attached to specific notices.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `attachment_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each uploaded attachment. |
| `notice_id` | `int` | `11` | FK | NOT NULL | *None* | References `notices(notice_id)` to link the file to a notice. |
| `filename` | `varchar` | `255` | — | NOT NULL | *None* | Original or stored name of the attached file. |
| `filepath` | `varchar` | `255` | — | NOT NULL | *None* | Server directory path or URL where the file is saved. |
| `uploaded_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the file was uploaded. |

---

### 4.5 `comments`
Stores user comments and discussions posted under specific notices.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `comment_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each comment. |
| `notice_id` | `int` | `11` | FK | NOT NULL | *None* | References `notices(notice_id)` indicating which notice was commented on. |
| `user_id` | `int` | `11` | FK | NOT NULL | *None* | References `users(user_id)` identifying who wrote the comment. |
| `content` | `text` | — | — | NOT NULL | *None* | Text body of the user's comment. |
| `status` | `varchar` | `20` | — | NOT NULL | `'approved'` | Moderation state of the comment (defaults to `'approved'`). |
| `created_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the comment was submitted. |

---

### 4.6 `bookmarks`
Stores saved notices bookmarked by users for quick future access.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `bookmark_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each bookmark record. |
| `user_id` | `int` | `11` | FK | NOT NULL | *None* | References `users(user_id)` identifying the user who saved the notice. |
| `notice_id` | `int` | `11` | FK | NOT NULL | *None* | References `notices(notice_id)` identifying the saved notice. |
| `created_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the bookmark was created. |

---

### 4.7 `user_notice_views`
Tracks individual view events by users on specific notices.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `view_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each individual view log entry. |
| `user_id` | `int` | `11` | FK | NOT NULL | *None* | References `users(user_id)` identifying the user who viewed the notice. |
| `notice_id` | `int` | `11` | FK | NOT NULL | *None* | References `notices(notice_id)` identifying the notice that was viewed. |
| `viewed_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the user viewed the notice. |

---

### 4.8 `notifications`
Stores system alerts and notifications directed to specific users.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `notification_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each notification. |
| `user_id` | `int` | `11` | FK | NOT NULL | *None* | References `users(user_id)` identifying the recipient user. |
| `message` | `text` | — | — | NOT NULL | *None* | Text content of the notification message. |
| `is_read` | `tinyint` | `1` | — | NOT NULL | `0` | Read status flag (`0` = unread, `1` = read). |
| `created_at` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the notification was generated. |

---

### 4.9 `audit_logs`
Records security and administrative actions performed by users for accountability and auditing.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `log_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each audit log entry. |
| `user_id` | `int` | `11` | FK | NOT NULL | *None* | References `users(user_id)` identifying the user who performed the action. |
| `action` | `varchar` | `100` | — | NOT NULL | *None* | Short label describing the action taken (e.g., login, delete notice). |


| `details` | `text` | — | — | NULL | `NULL` | Additional contextual information regarding the logged action. |
| `ip_address` | `varchar` | `45` | — | NULL | `NULL` | IPv4 or IPv6 address from which the action originated. |
| `timestamp` | `timestamp` | — | — | NULL | `current_timestamp()` | Date and time when the action occurred. |

---

### 4.10 `settings`
Stores global key-value configuration settings for the application.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `setting_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each configuration setting. |
| `setting_name` | `varchar` | `100` | — | NOT NULL | *None* | Key name of the system setting. |
| `setting_value` | `text` | — | — | NOT NULL | *None* | Configured value assigned to the setting. |
| `description` | `text` | — | — | NULL | `NULL` | Explanation of what the configuration setting controls. |

---

## 6. Database Constraints
The following constraints are explicitly defined in the `cnbs_db` schema to enforce data integrity:

* **PRIMARY KEY (`PK`):** Every table has a single-column `int(11)` primary key (`attachment_id`, `log_id`, `bookmark_id`, `category_id`, `comment_id`, `notice_id`, `notification_id`, `setting_id`, `user_id`, `view_id`) to uniquely identify each record.
* **AUTO_INCREMENT:** Applied to all 10 primary key columns so IDs generate sequentially upon record insertion.
* **NOT NULL:** Enforced on all essential fields (such as primary keys, foreign keys, titles, content, usernames, emails, passwords, statuses, and setting values) to prevent incomplete records.
* **DEFAULT Values:**
  * `current_timestamp()` is set as the default on all timestamp columns (`created_at`, `uploaded_at`, `viewed_at`, `timestamp`).
  * `users.role` defaults to `'resident'`, and `users.status` defaults to `'active'`.
  * `notices.priority` defaults to `'Medium'`, and `notices.views` defaults to `0`.
  * `comments.status` defaults to `'approved'`.
  * `notifications.is_read` defaults to `0`.
* **ENUM Constraints:** Restricts values to predefined lists on `users.role` (`'resident'`, `'community_manager'`, `'admin'`) and `notices.priority` (`'High'`, `'Medium'`, `'Low'`).
* **FOREIGN KEY & Referential Integrity (`ON DELETE CASCADE`):** All 11 foreign key constraints enforce referential integrity with `ON DELETE CASCADE`. If a parent record in `users`, `notices`, or `categories` is deleted, all dependent child records are automatically removed to prevent orphaned rows.
* **Indexes (`KEY`):** Non-unique indexes are created on every foreign key column (`notice_id`, `user_id`, `category_id`) to optimize query performance during joins.
* **UNIQUE Constraints:** *Note:* No explicit `UNIQUE` constraints are currently defined in the SQL schema (e.g., on `users.email`, `users.username`, or `settings.setting_name`).

---

## 7. Table Relationships
The database uses a relational model centered around `users`, `notices`, and `categories`. All relationships are **One-to-Many (1:N)** enforced via foreign keys with `ON DELETE CASCADE`:

1. **`users` to `notices` (1:N):** One user can create multiple notices (`notices.user_id` -> `users.user_id`).
2. **`categories` to `notices` (1:N):** One category can contain multiple notices (`notices.category_id` -> `categories.category_id`).
3. **`notices` to `attachments` (1:N):** One notice can have multiple file attachments (`attachments.notice_id` -> `notices.notice_id`).
4. **`notices` to `comments` (1:N):** One notice can receive multiple comments (`comments.notice_id` -> `notices.notice_id`).
5. **`users` to `comments` (1:N):** One user can post multiple comments (`comments.user_id` -> `users.user_id`).
6. **`users` to `bookmarks` (1:N) & `notices` to `bookmarks` (1:N):** Acts as a bridge between users and notices, allowing users to bookmark multiple notices and notices to be bookmarked by multiple users (`bookmarks.user_id` -> `users.user_id`; `bookmarks.notice_id` -> `notices.notice_id`).
7. **`users` to `user_notice_views` (1:N) & `notices` to `user_notice_views` (1:N):** Tracks which users have viewed which notices (`user_notice_views.user_id` -> `users.user_id`; `user_notice_views.notice_id` -> `notices.notice_id`).
8. **`users` to `notifications` (1:N):** One user can receive multiple system notifications (`notifications.user_id` -> `users.user_id`).
9. **`users` to `audit_logs` (1:N):** One user can generate multiple audit log entries (`audit_logs.user_id` -> `users.user_id`).
10. **`settings` (Standalone):** Operates independently without foreign key dependencies to store system-wide configuration parameters.

---

## 8. Entity Relationship Diagram (ERD)
An entity relationship diagram (ERD) is used to give a visual picture of what a database looks like. It shows the structure of the various tables (entities) and how they relate to one another. The attributes, primary key, foreign key and type of relationship (one-to-many for example) for each table is shown. This allows the developer, dba and other interested parties to see the flow of the data without having to go through the actual sql code. An ERD can help avoid mistakes in the design of a database and gives guidance to the developer when writing queries or adding functionality to an application. Everyone on the team understands what the database does.
<img width="1354" height="832" alt="image" src="https://github.com/user-attachments/assets/f7d80593-af07-49c5-801d-8e9728443ae4" />


## 9. Conclusion
The `cnbs_db` database provides a clean, normalized relational structure tailored for a Community Notice Board System. By organizing core entities (`users`, `notices`, `categories`) alongside supporting interaction and tracking tables (`comments`, `bookmarks`, `attachments`, `notifications`, `user_notice_views`, `audit_logs`, `settings`) and enforcing referential integrity via `InnoDB` foreign keys with `ON DELETE CASCADE`, the schema ensures reliable data management and scalability.
