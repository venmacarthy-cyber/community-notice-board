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
The `cnbs_db` schema follows consistent naming rules across all database objects:
* **Case Style:** All table names and column names use `snake_case` (all lowercase letters with words separated by underscores).
* **Table Names:** Plural nouns are used to represent collections of entities (e.g., `users`, `notices`, `categories`, `comments`, `bookmarks`). Junction and tracking tables use descriptive compound plural names (e.g., `user_notice_views`, `audit_logs`).
* **Primary Keys (PK):** Named using the singular form of the entity followed by `_id` (e.g., `user_id` in `users`, `notice_id` in `notices`, `log_id` in `audit_logs`).
* **Foreign Keys (FK):** Retain the exact column name of the primary key they reference in the parent table (e.g., `user_id`, `notice_id`, and `category_id`) to maintain clarity across joins.
* **Timestamps & Booleans:** Timestamp columns generally end with `_at` (e.g., `created_at`, `uploaded_at`, `viewed_at`), while boolean flags use the `is_` prefix (e.g., `is_read`). *(Exception: `audit_logs.timestamp` is an exception to our `_at` naming convention, as this is how it is implemented in the SQL database.)*

---

## 4. Data Dictionary & 5. Table Attributes

### 4.1 `users`
Stores account details, credentials, roles, and statuses for all system users.

| Field / Column Name | Data Type | Length / Size | Key | Null / Not Null | Default Value | Description / Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `user_id` | `int` | `11` | PK | NOT NULL | `AUTO_INCREMENT` | Unique identifier for each registered user. |
| `username` | `varchar` | `50` | — | NOT NULL | *None* | Display or login username of the user. |
| `email` | `varchar` | `100` | — | NOT NULL | *None* | Email address associated with the user account. |
| `password` | `varchar` | `255` | — | NOT NULL | *None* | Stores user passwords; passwords should be securely hashed before being stored (the current sample values in the database are placeholders and do not demonstrate actual password hashing). |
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
| `status` | `varchar` | `20` | — | NOT NULL | `'approved'` | Moderation state of the comment (currently defaults to `'approved'` in the SQL schema; should be updated to `'pending'` if pre-publication comment moderation is enforced). |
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
| `timestamp` | `timestamp` | — | — | NULL | `current_timestamp()` | Records when an audit action occurred. |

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

* **PRIMARY KEY (`PK`):** There are **10 primary keys** in total—one single-column `int(11)` primary key per table (`attachment_id`, `log_id`, `bookmark_id`, `category_id`, `comment_id`, `notice_id`, `notification_id`, `setting_id`, `user_id`, and `view_id`)—to uniquely identify each record.
* **AUTO_INCREMENT:** All **10 primary keys** use `AUTO_INCREMENT` so sequential IDs generate automatically upon record insertion.
* **NOT NULL:** Enforced on all essential fields (such as primary keys, foreign keys, titles, content, usernames, emails, passwords, statuses, and setting values) to prevent incomplete records.
* **DEFAULT Values:**
  * `current_timestamp()` is set as the default on all timestamp columns (`created_at`, `uploaded_at`, `viewed_at`, and `timestamp`).
  * `users.role` defaults to `'resident'`, and `users.status` defaults to `'active'`.
  * `notices.priority` defaults to `'Medium'`, and `notices.views` defaults to `0`.
  * `comments.status` defaults to `'approved'`.
  * `notifications.is_read` defaults to `0`.
* **ENUM Constraints:** Restricts values to predefined lists on `users.role` (`'resident'`, `'community_manager'`, `'admin'`) and `notices.priority` (`'High'`, `'Medium'`, `'Low'`).
* **FOREIGN KEY & Referential Integrity (`ON DELETE CASCADE`):** There are **11 foreign key constraints** across the database, all currently configured with `ON DELETE CASCADE` in `cnbs_db.sql`. Deleting a parent record in `users`, `notices`, or `categories` automatically removes all dependent child records to prevent orphaned rows. *(Design Note: For `categories` and `audit_logs`, `ON DELETE RESTRICT` or `ON DELETE SET NULL` may be considered in future updates to preserve historical audit trails and prevent accidental deletion of notices when removing a category.)*
* **Indexes (`KEY`):** Primary key (`PRIMARY`) indexes are implemented on all 10 primary key columns, and non-unique foreign key (`KEY`) indexes are implemented on all 11 foreign key columns (`notice_id`, `user_id`, and `category_id`) to optimize join performance.
* **UNIQUE Constraints:** There are currently **no explicit `UNIQUE` constraints** defined in the SQL schema on fields such as `username` and `email`. Adding `UNIQUE` constraints on these columns may be considered as a possible future improvement to prevent duplicate user accounts.

---

## 7. Table Relationships
The database uses a relational model centered around `users`, `notices`, and `categories`. All **11 foreign key relationships** are **One-to-Many (1:N)** and enforce `ON DELETE CASCADE` referential integrity:

1. **`users` to `notices` (1:N):** `notices.user_id` references `users(user_id)` (`ON DELETE CASCADE`) — One user can create multiple notices; deleting a user deletes their notices.
2. **`categories` to `notices` (1:N):** `notices.category_id` references `categories(category_id)` (`ON DELETE CASCADE`) — One category can classify multiple notices; deleting a category deletes its notices.
3. **`notices` to `attachments` (1:N):** `attachments.notice_id` references `notices(notice_id)` (`ON DELETE CASCADE`) — One notice can have multiple file attachments; deleting a notice deletes its attachments.
4. **`notices` to `comments` (1:N):** `comments.notice_id` references `notices(notice_id)` (`ON DELETE CASCADE`) — One notice can receive multiple comments; deleting a notice deletes its comments.
5. **`users` to `comments` (1:N):** `comments.user_id` references `users(user_id)` (`ON DELETE CASCADE`) — One user can post multiple comments; deleting a user deletes their comments.
6. **`users` to `bookmarks` (1:N):** `bookmarks.user_id` references `users(user_id)` (`ON DELETE CASCADE`) — One user can bookmark multiple notices; deleting a user deletes their bookmarks.
7. **`notices` to `bookmarks` (1:N):** `bookmarks.notice_id` references `notices(notice_id)` (`ON DELETE CASCADE`) — One notice can be bookmarked by multiple users; deleting a notice removes its bookmarks.
8. **`users` to `user_notice_views` (1:N):** `user_notice_views.user_id` references `users(user_id)` (`ON DELETE CASCADE`) — One user can generate multiple notice view records; deleting a user deletes their view history.
9. **`notices` to `user_notice_views` (1:N):** `user_notice_views.notice_id` references `notices(notice_id)` (`ON DELETE CASCADE`) — One notice can be viewed multiple times across users; deleting a notice deletes its view logs.
10. **`users` to `notifications` (1:N):** `notifications.user_id` references `users(user_id)` (`ON DELETE CASCADE`) — One user can receive multiple system notifications; deleting a user deletes their notifications.
11. **`users` to `audit_logs` (1:N):** `audit_logs.user_id` references `users(user_id)` (`ON DELETE CASCADE`) — One user can generate multiple audit log entries; deleting a user deletes their audit logs.

* **`settings` (Standalone Table):** Operates independently without foreign key relationships to store global system configuration parameters.

---

## 8. Entity Relationship Diagram (ERD)
The Entity Relationship Diagram (ERD) below visually maps all 10 tables of `cnbs_db` (`users`, `categories`, `notices`, `attachments`, `comments`, `bookmarks`, `user_notice_views`, `notifications`, `audit_logs`, and `settings`), illustrating each entity's attributes, primary keys, foreign keys, and 11 one-to-many (`1:N`) relationships. This gives developers, database administrators, and stakeholders a clear visual blueprint of the data flow without having to read raw SQL code, helping prevent design flaws and guiding query and feature development across the team.


<img width="1354" height="832" alt="WhatsApp Image 2026-12-10 at 9 10 42 PM" src="https://github.com/user-attachments/assets/401c5134-3f33-42c3-a8e1-f395a8e307d8" />


---

## 9. Conclusion
The `cnbs_db` database features a structured relational design normalized to **Third Normal Form (3NF)** for the Community Notice Board System—every table uses atomic column values (1NF), relies on a single-column `AUTO_INCREMENT` primary key with no partial dependencies (2NF), and contains no transitive dependencies among non-key attributes (3NF). By organizing core entities (`users`, `notices`, `categories`) alongside supporting interaction and tracking tables (`comments`, `bookmarks`, `attachments`, `notifications`, `user_notice_views`, `audit_logs`, `settings`), indexing all primary and foreign keys, and enforcing referential integrity across all 11 foreign keys with `InnoDB` and `ON DELETE CASCADE`, the schema ensures strong data consistency and reliable management across the application.
