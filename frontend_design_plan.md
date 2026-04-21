# Project Analysis & Frontend Design Specification

## 1. Project Analysis
The current project is a Laravel 11 application using **Inertia.js** with **Vue 3**. It features a service management system where services can have unlimited nested children (sub-services) and associated dynamic forms.

### Current State:
- **Models**: `Service`, `Form`, `FormField`.
- **Database**: `services` table supports recursive relationships via `parent_id`.
- **Admin**: A functional admin dashboard exists for managing services and forms.
- **Frontend**: Basic `Services/Index` and `Services/Show` pages exist but lack a cohesive "Premium" design and a dedicated frontend layout.

---

## 2. Dynamic Menu Logic (Unlimited Children)
To handle "unlimited children" in the header menu, we will implement a recursive Vue component.
- **Data Source**: A shared Inertia prop `navigationServices` will be passed from `HandleInertiaRequests` middleware, fetching only top-level services with their nested children.
- **Recursive Component**: `NavLink.vue` or `MenuDropdown.vue` will call itself if a service has children.

---

## 3. UI/UX Design System
We will follow a **Modern Big Tech Aesthetic**:
- **Palette**: Deep slates, vibrant primary accents (e.g., Indigo or Electric Blue), and plenty of whitespace.
- **Effects**: Subtle glassmorphism for the header, smooth hover transitions, and rounded (`3xl`) corners.
- **Typography**: Inter or Montserrat for a clean, professional look.

---

## 4. Proposed Folder Structure
```text
resources/js/
├── Components/
│   ├── Frontend/
│   │   ├── Header.vue            # Sticky header with recursive menu
│   │   ├── Footer.vue            # Modern multi-column footer
│   │   ├── HeroSlider.vue        # Image slider for home page
│   │   ├── ServiceCard.vue       # Interactive card component
│   │   └── SubServiceCard.vue    # Optimized layout for nested services
├── Layouts/
│   └── FrontendLayout.vue        # Main wrapper for all public pages
└── Pages/
    ├── Home.vue                  # Replaces or updates Welcome.vue
    └── Services/
        └── Show.vue              # Enhanced detail page with sub-services and forms
```

---

## 5. Component Specifications

### A. Frontend Header
- **Logo**: Site branding on the left.
- **Nav Links**: 
    - Home
    - Services (Dropdown with dynamic services)
    - Contact/About (Optional)
- **Submenu**: Nested flyout menus for sub-services.
- **Mobile Menu**: Full-screen overlay or slide-out drawer with accordion-style navigation for nested items.

### B. Home Page (Hero + Services)
- **Hero Slider**: A high-impact slider using Swiper.js or similar, focusing on high-quality service imagery.
- **Service Cards Grid**: 
    - Image (Hover zoom effect).
    - Name (Bold typography).
    - "Read More" button (Styled with gradients).

### C. Service Details Page
- **Breadcrumbs**: For easy navigation back through nested services.
- **Sub-Service Section**: If the current service has children, display them as cards.
- **Dynamic Form**: Standardized form layout integrated using data from the `forms` relationship.
- **Mobile Responsive**: Stacked layout for cards and forms on smaller screens.

---

## 6. Route & Controller Updates
- **Public Routes**: Grouped under a clean namespace.
- **Data Sharing**: Optimize `HandleInertiaRequests` to provide the navigation tree globally to avoid redundant queries.

---

## 7. Implementation Plan (Phase 1: Structure)
1. **Creation of `FrontendLayout`**: Setting the base for public pages.
2. **Global Navigation Data**: Updating Middleware to fetch the service tree.
3. **Component Development**: Building Header, Footer, and Service Cards.
4. **Page Assembly**: Updating Home and Service Details.
