# Training Management System Documentation

## 1. Overview

This application is a Laravel-based Training Management System with two main sides:

- Public side:
  Shows active trainings and allows a trainee to register for a selected training.
- Admin side:
  Allows authenticated users to manage training categories, trainings, institutions, professions, trainers, trainees, and admin users.

The system uses:

- Laravel routing and controllers for request handling
- Eloquent models for data access and relationships
- Blade views and Blade components for the UI
- Mail for registration confirmation emails
- A custom PDF builder and HTML-based Excel export for trainee reports

## 2. Main Modules

### 2.1 Public Training Catalogue

**Purpose**

- Displays active trainings to the public
- Filters trainings by active category
- Shows a training detail page with a registration form

**How it works**

1. The home page loads only active categories that have at least one active training.
2. The public training detail page only opens when:
   - the training status is `active`
   - the linked category status is `active`
3. A trainee can register by providing:
   - name
   - email
   - phone number
   - profession
   - institution
4. If the user chooses `other` as institution, a new institution is created with `firstOrCreate`.
5. The trainee is created or updated by email.
6. The trainee is linked to the training through the `training_trainee` pivot table.
7. A registration confirmation email is sent.

### 2.2 Authentication

**Purpose**

- Allows admin users to log in and out
- Protects admin routes with the `auth` middleware

**How it works**

- Guests can access `/login`
- Successful login redirects to `/dashboard`
- Logout invalidates the session and regenerates the CSRF token

### 2.3 Dashboard

**Purpose**

- Entry point for authenticated administrators

**How it works**

- `DashboardController` returns the admin dashboard view

### 2.4 Training Categories Module

**Purpose**

- Maintains training category records
- Organizes trainings under categories

**Key behavior**

- Category names are unique
- Category slugs are auto-generated in the model
- Only active categories are shown publicly when they have active trainings

### 2.5 Trainings Module

**Purpose**

- Manages training records
- Shows training details and registered trainees
- Exports trainees as PDF and Excel

**Key behavior**

- Training slugs are auto-generated and used for route model binding
- Each training belongs to one category
- Trainings can have many trainees and many trainers
- Export endpoints generate:
  - PDF using `App\Support\SimplePdfBuilder`
  - Excel-compatible output using an HTML view

### 2.6 Trainers Module

**Purpose**

- Lists trainers
- Shows trainings conducted by each trainer
- Allows edit and delete operations

**Key behavior**

- Each trainer belongs to one profession
- Each trainer can conduct many trainings through the `training_trainer` pivot
- The old text `profession` column has been removed; trainers now rely on `profession_id`

### 2.7 Trainees Module

**Purpose**

- Lists trainees
- Shows trainings attended by a trainee

**Key behavior**

- Each trainee belongs to one profession
- Each trainee may belong to one institution
- Each trainee can attend many trainings through the `training_trainee` pivot

### 2.8 Professions Module

**Purpose**

- Manages professions used by trainers and trainees

**Key behavior**

- Profession names are unique
- A profession can be linked to many trainers and many trainees

### 2.9 Institutions Module

**Purpose**

- Manages institutions connected to trainees

**Key behavior**

- Institution names are unique
- A single institution can have many trainees
- Public registration can create new institutions on demand

### 2.10 User Management Module

**Purpose**

- Manages admin users
- Supports profile and password updates

**Key behavior**

- Users can be created, edited, and deleted
- A user cannot delete their own account
- Password updates require the current password

### 2.11 Reporting and Communication

**Purpose**

- Sends trainee registration confirmation emails
- Exports trainee lists for a training

**How it works**

- Email:
  `App\Mail\TraineeRegistrationMail` sends the confirmation message after public registration.
- PDF:
  `App\Support\SimplePdfBuilder` creates a styled PDF report for training trainees.
- Excel:
  The system renders an HTML view and returns it with an Excel-compatible content type.

## 3. Database Tables

This section documents all tables defined by the current migrations.

### 3.1 `training_categories`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Category identifier |
| `name` | string | required, indexed, unique | Category name |
| `slug` | string | unique | URL-friendly identifier |
| `description` | text | required | Category description |
| `status` | enum | `active`, `not_active`, indexed, default `active` | Category status |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Relationships**

- One category has many trainings

### 3.2 `trainings`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Training identifier |
| `training_category_id` | bigint | FK -> `training_categories.id`, indexed | Parent category |
| `name` | string | required, indexed | Training name |
| `slug` | string | unique | Route key used in URLs |
| `start_date` | date | required | Training start date |
| `end_date` | date | required | Training end date |
| `description` | text | required | Training description |
| `status` | enum | `draft`, `active`, `completed`, `cancelled`, indexed, default `draft` | Training lifecycle state |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Indexes**

- `name`
- `training_category_id + start_date`
- `training_category_id + status`

**Relationships**

- Many trainings belong to one category
- Many trainings belong to many trainers
- Many trainings belong to many trainees
- Many trainings belong to many users through `training_user`

### 3.3 `professions`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Profession identifier |
| `name` | string | required, indexed, unique | Profession name |
| `status` | enum | `active`, `not_active`, indexed, default `active` | Profession status |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Relationships**

- One profession has many trainers
- One profession has many trainees

### 3.4 `institutions`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Institution identifier |
| `name` | string | unique | Institution name |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Relationships**

- One institution has many trainees

### 3.5 `trainers`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Trainer identifier |
| `profession_id` | bigint | FK -> `professions.id`, indexed | Trainer profession |
| `name` | string | required, indexed | Trainer name |
| `email` | string | unique | Trainer email |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Relationships**

- Many trainers belong to one profession
- Many trainers belong to many trainings through `training_trainer`

### 3.6 `trainees`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Trainee identifier |
| `profession_id` | bigint | FK -> `professions.id` | Trainee profession |
| `institution_id` | bigint | nullable, FK -> `institutions.id` | Trainee institution |
| `name` | string | required, indexed | Trainee name |
| `email` | string | unique | Trainee email |
| `phone_number` | string(30) | required | Trainee phone number |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Relationships**

- Many trainees belong to one profession
- Many trainees may belong to one institution
- Many trainees belong to many trainings through `training_trainee`

### 3.7 `users`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | User identifier |
| `name` | string | required | User name |
| `email` | string | unique | User email |
| `email_verified_at` | timestamp | nullable | Email verification time |
| `password` | string | required | Hashed password |
| `remember_token` | string | nullable | Remember-me token |
| `created_at` | timestamp | nullable by Laravel | Record creation time |
| `updated_at` | timestamp | nullable by Laravel | Record update time |

**Relationships**

- Many users belong to many trainings through `training_user`

### 3.8 `training_trainer`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Pivot identifier |
| `training_id` | bigint | FK -> `trainings.id` | Linked training |
| `trainer_id` | bigint | FK -> `trainers.id` | Linked trainer |
| `created_at` | timestamp | nullable by Laravel | Link creation time |
| `updated_at` | timestamp | nullable by Laravel | Link update time |

**Constraints**

- Unique pair: `training_id`, `trainer_id`

### 3.9 `training_trainee`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Pivot identifier |
| `training_id` | bigint | FK -> `trainings.id` | Linked training |
| `trainee_id` | bigint | FK -> `trainees.id` | Linked trainee |
| `created_at` | timestamp | nullable by Laravel | Link creation time |
| `updated_at` | timestamp | nullable by Laravel | Link update time |

**Constraints**

- Unique pair: `training_id`, `trainee_id`

### 3.10 `training_user`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Pivot identifier |
| `training_id` | bigint | FK -> `trainings.id` | Linked training |
| `user_id` | bigint | FK -> `users.id` | Linked user |
| `created_at` | timestamp | nullable by Laravel | Link creation time |
| `updated_at` | timestamp | nullable by Laravel | Link update time |

**Constraints**

- Unique pair: `training_id`, `user_id`

**Current usage note**

- The `User` model defines the relationship, but the current controllers and views do not actively manage this pivot.

### 3.11 `password_reset_tokens`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `email` | string | PK | User email |
| `token` | string | required | Password reset token |
| `created_at` | timestamp | nullable | Token creation time |

### 3.12 `sessions`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | string | PK | Session identifier |
| `user_id` | bigint | nullable, indexed | Authenticated user |
| `ip_address` | string(45) | nullable | Client IP |
| `user_agent` | text | nullable | Browser/device agent |
| `payload` | longText | required | Serialized session data |
| `last_activity` | integer | indexed | Last activity timestamp |

### 3.13 `cache`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `key` | string | PK | Cache key |
| `value` | mediumText | required | Cached value |
| `expiration` | bigint | indexed | Cache expiry timestamp |

### 3.14 `cache_locks`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `key` | string | PK | Lock key |
| `owner` | string | required | Lock owner |
| `expiration` | bigint | indexed | Lock expiry timestamp |

### 3.15 `jobs`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Job identifier |
| `queue` | string | indexed | Queue name |
| `payload` | longText | required | Serialized job payload |
| `attempts` | tinyint unsigned | required | Attempt count |
| `reserved_at` | integer unsigned | nullable | Reservation timestamp |
| `available_at` | integer unsigned | required | Availability timestamp |
| `created_at` | integer unsigned | required | Creation timestamp |

### 3.16 `job_batches`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | string | PK | Batch identifier |
| `name` | string | required | Batch name |
| `total_jobs` | integer | required | Total jobs in batch |
| `pending_jobs` | integer | required | Pending jobs |
| `failed_jobs` | integer | required | Failed job count |
| `failed_job_ids` | longText | required | Failed job IDs |
| `options` | mediumText | nullable | Batch options |
| `cancelled_at` | integer | nullable | Cancellation timestamp |
| `created_at` | integer | required | Creation timestamp |
| `finished_at` | integer | nullable | Completion timestamp |

### 3.17 `failed_jobs`

| Attribute | Type | Constraints | Description |
|---|---|---|---|
| `id` | bigint | PK | Failed job identifier |
| `uuid` | string | unique | Job UUID |
| `connection` | text | required | Queue connection |
| `queue` | text | required | Queue name |
| `payload` | longText | required | Serialized job payload |
| `exception` | longText | required | Failure details |
| `failed_at` | timestamp | default current | Failure timestamp |

## 4. Relationship Summary

### Core relationships

- `training_categories` 1 -> many `trainings`
- `professions` 1 -> many `trainers`
- `professions` 1 -> many `trainees`
- `institutions` 1 -> many `trainees`
- `trainings` many -> many `trainers` via `training_trainer`
- `trainings` many -> many `trainees` via `training_trainee`
- `trainings` many -> many `users` via `training_user`

### Practical view

- A category groups trainings
- A profession groups both trainers and trainees
- An institution groups trainees
- A training can be delivered by multiple trainers
- A training can have multiple registered trainees

## 5. Route Documentation

The application currently exposes 53 routes.

### 5.1 Public Routes

| Method | URI | Name | Controller Action | Purpose |
|---|---|---|---|---|
| GET | `/` | `home` | `HomeController` | Public training catalogue |
| GET | `/training/{training}` | `public-trainings.show` | `PublicTrainingController@show` | Public training details and registration form |
| POST | `/training/{training}/register` | `public-trainings.register` | `PublicTrainingController@register` | Submit trainee registration |

### 5.2 Guest Routes

| Method | URI | Name | Controller Action | Purpose |
|---|---|---|---|---|
| GET | `/login` | `login` | `AuthenticatedSessionController@create` | Show login form |
| POST | `/login` | `login.store` | `AuthenticatedSessionController@store` | Authenticate user |

### 5.3 Authenticated Admin Routes

#### General admin

| Method | URI | Name | Controller Action | Purpose |
|---|---|---|---|---|
| GET | `/dashboard` | `dashboard` | `DashboardController` | Admin dashboard |
| POST | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | Logout |
| GET | `/profile` | `profile.edit` | `ProfileController@edit` | Edit own profile |
| PUT | `/profile` | `profile.update` | `ProfileController@update` | Update own profile |
| PUT | `/profile/password` | `profile.password.update` | `PasswordController@update` | Change own password |

#### Training categories

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/training-categories` | `training-categories.index` | `TrainingCategoryController@index` |
| GET | `/training-categories/create` | `training-categories.create` | `TrainingCategoryController@create` |
| POST | `/training-categories` | `training-categories.store` | `TrainingCategoryController@store` |
| GET | `/training-categories/{training_category}` | `training-categories.show` | `TrainingCategoryController@show` |
| GET | `/training-categories/{training_category}/edit` | `training-categories.edit` | `TrainingCategoryController@edit` |
| PUT/PATCH | `/training-categories/{training_category}` | `training-categories.update` | `TrainingCategoryController@update` |
| DELETE | `/training-categories/{training_category}` | `training-categories.destroy` | `TrainingCategoryController@destroy` |

#### Institutions

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/institutions` | `institutions.index` | `InstitutionController@index` |
| GET | `/institutions/create` | `institutions.create` | `InstitutionController@create` |
| POST | `/institutions` | `institutions.store` | `InstitutionController@store` |
| GET | `/institutions/{institution}` | `institutions.show` | `InstitutionController@show` |
| GET | `/institutions/{institution}/edit` | `institutions.edit` | `InstitutionController@edit` |
| PUT/PATCH | `/institutions/{institution}` | `institutions.update` | `InstitutionController@update` |
| DELETE | `/institutions/{institution}` | `institutions.destroy` | `InstitutionController@destroy` |

#### Trainings

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/trainings` | `trainings.index` | `TrainingController@index` |
| GET | `/trainings/create` | `trainings.create` | `TrainingController@create` |
| POST | `/trainings` | `trainings.store` | `TrainingController@store` |
| GET | `/trainings/{training}` | `trainings.show` | `TrainingController@show` |
| GET | `/trainings/{training}/edit` | `trainings.edit` | `TrainingController@edit` |
| PUT/PATCH | `/trainings/{training}` | `trainings.update` | `TrainingController@update` |
| DELETE | `/trainings/{training}` | `trainings.destroy` | `TrainingController@destroy` |
| GET | `/trainings/{training}/export/pdf` | `trainings.export.pdf` | `TrainingController@exportPdf` |
| GET | `/trainings/{training}/export/excel` | `trainings.export.excel` | `TrainingController@exportExcel` |

#### Trainers

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/trainers` | `trainers.index` | `TrainerController@index` |
| GET | `/trainers/{trainer}` | `trainers.show` | `TrainerController@show` |
| GET | `/trainers/{trainer}/edit` | `trainers.edit` | `TrainerController@edit` |
| PUT/PATCH | `/trainers/{trainer}` | `trainers.update` | `TrainerController@update` |
| DELETE | `/trainers/{trainer}` | `trainers.destroy` | `TrainerController@destroy` |

#### Trainees

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/trainees` | `trainees.index` | `TraineeController@index` |
| GET | `/trainees/{trainee}` | `trainees.show` | `TraineeController@show` |

#### Professions

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/professions` | `professions.index` | `ProfessionController@index` |
| GET | `/professions/create` | `professions.create` | `ProfessionController@create` |
| POST | `/professions` | `professions.store` | `ProfessionController@store` |
| GET | `/professions/{profession}` | `professions.show` | `ProfessionController@show` |
| GET | `/professions/{profession}/edit` | `professions.edit` | `ProfessionController@edit` |
| PUT/PATCH | `/professions/{profession}` | `professions.update` | `ProfessionController@update` |
| DELETE | `/professions/{profession}` | `professions.destroy` | `ProfessionController@destroy` |

#### Users

| Method | URI | Name | Controller Action |
|---|---|---|---|
| GET | `/users` | `users.index` | `UserManagementController@index` |
| GET | `/users/create` | `users.create` | `UserManagementController@create` |
| POST | `/users` | `users.store` | `UserManagementController@store` |
| GET | `/users/{user}/edit` | `users.edit` | `UserManagementController@edit` |
| PUT/PATCH | `/users/{user}` | `users.update` | `UserManagementController@update` |
| DELETE | `/users/{user}` | `users.destroy` | `UserManagementController@destroy` |

## 6. How the System Works End-to-End

### 6.1 Public browsing flow

1. A visitor opens `/`.
2. The system loads active categories with active trainings.
3. The visitor selects a training.
4. The system opens `/training/{training-slug}`.
5. The training is shown only if both training and category are active.

### 6.2 Public registration flow

1. The visitor fills the registration form.
2. Validation checks required fields.
3. The institution is either selected or created.
4. The trainee is created or updated by email.
5. The trainee is attached to the training using `syncWithoutDetaching`.
6. A confirmation email is sent.

### 6.3 Training management flow

1. An admin logs in.
2. The admin creates categories and trainings.
3. Slugs are generated automatically by the models.
4. The admin can open a training detail page to see the category and registered trainees.
5. The admin can export the trainee list as PDF or Excel.

### 6.4 Trainer and trainee monitoring flow

1. Admin opens the trainers list to view trainers and conducted trainings count.
2. Admin opens a trainer record to view trainings conducted.
3. Admin opens the trainees list to view trainees and attended trainings count.
4. Admin opens a trainee record to view trainings attended.

### 6.5 Reference-data maintenance flow

Admins maintain:

- professions
- institutions
- training categories
- admin users

These records support registration, filtering, and reporting across the system.

## 7. Model and Behavior Notes

### 7.1 Route model binding

- `Training` uses `slug` as its route key via `getRouteKeyName()`
- Other main models use the default numeric ID route binding

### 7.2 Automatic slug generation

- `TrainingCategory` auto-generates a unique `slug`
- `Training` auto-generates a unique `slug`

### 7.3 Search behavior

Search is implemented in controllers using `when(...)` and `like` queries for:

- training categories
- institutions
- trainings
- trainers
- trainees
- professions
- users

### 7.4 Deletion behavior

- Category, profession, trainer, institution, and training deletion is handled through standard resource `destroy` methods
- Several foreign keys use `restrictOnDelete`, which prevents deleting referenced master records
- Pivot links for trainings cascade on delete

## 8. Important Constraints

- `training_categories.name` is unique
- `training_categories.slug` is unique
- `trainings.slug` is unique
- `professions.name` is unique
- `institutions.name` is unique
- `trainers.email` is unique
- `trainees.email` is unique
- `users.email` is unique
- Pivot tables prevent duplicate relationships through composite unique constraints

## 9. Current Implementation Notes

- The `training_user` pivot exists in the schema and the `User` model, but it is not currently surfaced in the main admin workflows.
- Public registration sends confirmation email immediately using `Mail::send`.
- PDF export is custom-built and does not rely on an external PDF package.
- Excel export is generated from an HTML view with Excel-compatible headers.

## 10. File Location

This documentation is saved at:

`/Applications/MAMP/htdocs/ternet-training/SYSTEM_DOCUMENTATION.md`
