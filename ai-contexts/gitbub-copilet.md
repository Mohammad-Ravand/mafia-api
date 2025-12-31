# Project Context

## Overview

This project is a **pure API project**, intended to provide backend endpoints for client applications (web, mobile, or other services).  
It follows **clean code**, **clean architecture**, and **SOLID design principles** to ensure maintainability, readability, and scalability.

The main goal is to have a **modular, versioned, and reusable API structure**.

---

## Project Structure

The project is organized to separate concerns clearly:

### 1. **Requests**
All API request validations are located in:



app/Http/Requests/Api/V1/


- Each request handles validation and authorization for a specific endpoint.
- Keeps controllers clean by moving validation logic out.
- Example:



StoreActionRequest.php


---

### 2. **Controllers**
All API controllers are located in:



app/Http/Controllers/Api/V1/


- Controllers handle HTTP requests and responses.
- Keep **business logic minimal**; delegate core logic to services.
- Example:



ActionController.php


---

### 3. **Resources**
All API response transformers are located in:



app/Http/Resources/V1/


- Encapsulate data formatting and transformation logic.
- Ensure consistent API responses.
- Example:



ActionResource.php


---

### 4. **Services**
All business logic is handled in **services**, located in:



app/Http/Services/


- Services contain the core application logic.
- Can be reused across multiple controllers or endpoints.
- Example:



ActionService.php


---

### 5. **Routes**
All API routes are versioned and defined in:



routes/api/v1.php


- All endpoints follow `/api/v1/` prefix.
- Keeps versioning clean for future updates (e.g., `/api/v2/`).
- Example route registration:

```php
Route::prefix('v1')->group(function () {
    Route::apiResource('actions', ActionController::class);
});

Clean Code & Architecture Principles

Single Responsibility Principle (SRP) – Each class has a single responsibility.

Open/Closed Principle (OCP) – Open for extension, closed for modification.

Liskov Substitution Principle (LSP) – Child classes must be replaceable for their parent classes.

Interface Segregation Principle (ISP) – Keep interfaces small and focused.

Dependency Inversion Principle (DIP) – Depend on abstractions, not concretions.

DRY & SOLID – Avoid code duplication and follow standard design principles.

API Versioning

All endpoints are prefixed with /api/v1/.

Future versions are separated cleanly into new route files (e.g., routes/api/v2.php) with corresponding requests, controllers, and resources.

Summary

This project is designed to be:

Modular – Requests, controllers, resources, and services are separated.

Clean & Maintainable – Follows SOLID and clean architecture principles.

API-First – Backend-only project for serving data via API.

Scalable – Adding new endpoints or versions is straightforward.

Reusable – Services can be shared across multiple controllers and modules.


This version now **matches your actual folder structure**.  

If you want, I can also create a **diagram in the README** showing the flow:  
`Request → Controller → Service → Resource → Response` for better developer understanding.  

Do you want me to add that diagram?
