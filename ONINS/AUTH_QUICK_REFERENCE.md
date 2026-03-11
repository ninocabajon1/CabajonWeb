# Symfony Authentication - Quick Reference

## 📁 Complete File List

### Configuration
- **`config/packages/security.yaml`** - Complete security configuration

### Controllers
- **`src/Controller/LoginController.php`** - Login/logout routes
- **`src/Controller/DashboardController.php`** - User dashboard (ROLE_USER)
- **`src/Controller/AdminController.php`** - Admin dashboard (ROLE_ADMIN)

### Templates
- **`templates/security/login.html.twig`** - Login form
- **`templates/dashboard/index.html.twig`** - User dashboard with role examples

### Entity (Already Exists)
- **`src/Entity/User.php`** - User entity implementing UserInterface

## 🔗 Routes

| Route | Controller | Access | Description |
|-------|-----------|--------|-------------|
| `/login` | LoginController | Public | Login form |
| `/logout` | LoginController | Public | Logout |
| `/dashboard` | DashboardController | ROLE_USER | User dashboard |
| `/admin` | AdminController | ROLE_ADMIN | Admin dashboard |

## 🎯 Key Features

✅ **Form-based authentication**  
✅ **Role-based access control** (ROLE_USER, ROLE_STAFF, ROLE_ADMIN)  
✅ **CSRF protection**  
✅ **Password hashing** (bcrypt/argon2i)  
✅ **Session management**  
✅ **Access control rules** in security.yaml  
✅ **Role checking** in templates with `is_granted()`  

## 🔑 Roles

- **ROLE_USER** - Base role (all authenticated users)
- **ROLE_STAFF** - Staff members
- **ROLE_ADMIN** - Administrators

## 📝 Usage Examples

### In Controller:
```php
#[IsGranted('ROLE_ADMIN')]  // Protect route
$this->isGranted('ROLE_ADMIN')  // Check role
$this->getUser()  // Get current user
```

### In Twig:
```twig
{% if is_granted('ROLE_ADMIN') %}  {# Check role #}
{% if app.user %}  {# Check if logged in #}
{{ app.user.username }}  {# Get username #}
```

## ✅ Ready to Use!

All files are complete and working. Just ensure your User entity has users in the database with proper roles.

