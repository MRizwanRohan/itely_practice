# Dynamic Implementation Plan - Hero Slider & Settings

This document outlines the plan to make the Hero Slider, Logo, and Favicon dynamic in the Italy Service project.

## 1. Database Schema

### `settings` table
- `id` (Primary Key)
- `key` (string, unique) - e.g., 'logo', 'favicon', 'site_name'
- `value` (text, nullable)
- `group` (string, default: 'general')
- `timestamps`

### `hero_sliders` table
- `id` (Primary Key)
- `title` (string, nullable)
- `subtitle` (string, nullable)
- `image_path` (string)
- `link` (string, nullable)
- `order` (integer, default: 0)
- `status` (boolean, default: true)
- `timestamps`

## 2. Folder Structure & Architecture (Repository-Service Pattern)

### Models
- `App\Models\Setting`
- `App\Models\HeroSlider`

### Interfaces
- `App\Repositories\Interfaces\SettingRepositoryInterface`
- `App\Repositories\Interfaces\HeroSliderRepositoryInterface`

### Repositories (Eloquent)
- `App\Repositories\Eloquent\SettingRepository`
- `App\Repositories\Eloquent\HeroSliderRepository`

### Services
- `App\Services\SettingService`
- `App\Services\HeroSliderService`

### Controllers
- [x] Admin Setting Controller
- [x] Backend Setting UI (Logo, Favicon, Social Links)
- [x] Dynamic Pages CRUD (Privacy Policy, Terms, etc.)
- [x] CKEditor Integration for Pages
- [x] Public Page View (Frontend)
- [x] Dynamic Footer (Contact Info, Social Links, Pages)
- [x] Shared settings via Inertia global props

## 3. Image Upload Handling
The existing `App\Services\ImageUploadService` will be used to handle image uploads for the Logo, Favicon, and Hero Slider images.

## 4. Implementation Steps

1.  **Migrations**: Create and run migrations for `settings` and `hero_sliders`.
2.  **Models**: Define the models with fillable properties.
3.  **Repositories**: Implement the data access layer.
4.  **Services**: Implement the business logic (including image upload handling).
5.  **Controllers**: Create administrative controllers for CRUD operations.
6.  **Routes**: Define admin routes for managing settings and sliders.
7.  **Frontend Integration**: Update the frontend to fetch and display dynamic data.

---
*Created by Antigravity AI*
