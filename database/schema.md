# Database Schema

## Core Tables

### `organizations`
- `id`
- `name`
- `slug`
- `industry`
- `country`
- `settings` JSON

### `users`
- `id`
- `organization_id`
- `name`
- `email`
- `password`
- `role`

### `contacts`
- `id`
- `organization_id`
- `owner_id`
- `merged_into_id`
- `first_name`
- `last_name`
- `email`
- `phone`
- `company`
- `job_title`
- `source`
- `status`
- `notes`
- `profile_photo_path`
- `last_contacted_at`

### `custom_fields`
- `id`
- `organization_id`
- `name`
- `slug`
- `type`
- `is_required`

### `custom_field_options`
- `id`
- `custom_field_id`
- `label`
- `value`

### `contact_custom_field_values`
- `id`
- `contact_id`
- `custom_field_id`
- `value`

### `contact_files`
- `id`
- `contact_id`
- `category`
- `original_name`
- `disk`
- `path`
- `mime_type`
- `size`
- `uploaded_by`

### `activity_logs`
- `id`
- `organization_id`
- `contact_id`
- `user_id`
- `event`
- `description`
- `properties` JSON
