# Symfony Authentication & Authorization Implementation Guide

## 📁 File Structure

```
ONINS/
├── config/
│   └── packages/
│       └── security.yaml                    # Security configuration
├── src/
│   ├── Controller/
│   │   ├── LoginController.php             # Login/logout routes
│   │   ├── DashboardController.php         # Protected user dashboard
│   │   └── AdminController.php              # Admin-only routes
│   └── Entity/
│       └── User.php                         # User entity (implements UserInterface)
└── templates/
    ├── security/
    │   └── login.html.twig                  # Login form template
    └── dashboard/
        └── index.html.twig                  # User dashboard template
```

## 🔐 1. Security Configuration (`config/packages/security.yaml`)

### Key Components:

1. **Password Hashers**: Uses Symfony's auto-detection (bcrypt/argon2i)
2. **User Provider**: Loads users from database using `App\Entity\User`
3. **Firewall**: Protects routes with form-based authentication
4. **Access Control**: Defines who can access which routes

### How It Works:

- **Firewall**: All routes are protected except `/login` and dev tools
- **Form Login**: Processes login form submissions
- **Access Control**: Rules evaluated top-to-bottom, first match wins

## 🎮 2. Controllers

### LoginController (`src/Controller/LoginController.php`)

**Routes:**
- `GET /login` - Display login form
- `POST /login` - Process login (handled by firewall)
- `GET /logout` - Logout user

**Features:**
- Shows login errors
- Pre-fills username on failed login
- Redirects if already logged in

### DashboardController (`src/Controller/DashboardController.php`)

**Route:** `GET /dashboard`

**Protection:** `#[IsGranted('ROLE_USER')]` - Any authenticated user

**Purpose:** Example of a protected route accessible to all logged-in users

### AdminController (`src/Controller/AdminController.php`)

**Route:** `GET /admin`

**Protection:** `#[IsGranted('ROLE_ADMIN')]` - Admin only

**Purpose:** Example of an admin-only protected route

## 🎨 3. Twig Templates

### Login Template (`templates/security/login.html.twig`)

**Features:**
- Username and password fields
- CSRF token protection
- Error message display
- Professional styling

**Form Fields:**
- `_username` - Username input
- `_password` - Password input
- `_csrf_token` - CSRF protection token

### Dashboard Template (`templates/dashboard/index.html.twig`)

**Features:**
- Shows current logged-in user information
- Role-based content display using `is_granted()`
- Logout button
- Examples of conditional rendering based on roles

## 🔑 4. Roles System

### Available Roles:

1. **ROLE_USER** - Base role (automatically assigned to all users)
2. **ROLE_STAFF** - Staff members
3. **ROLE_ADMIN** - Administrators

### Role Hierarchy:

```
ROLE_USER (base)
    └── ROLE_STAFF
        └── ROLE_ADMIN (highest)
```

**Note:** Users with `ROLE_ADMIN` automatically have access to `ROLE_USER` and `ROLE_STAFF` content.

## 🛡️ 5. Access Control Rules

Rules are defined in `security.yaml` under `access_control`:

```yaml
access_control:
    - { path: ^/login$, roles: PUBLIC_ACCESS }      # Public
    - { path: ^/admin, roles: ROLE_ADMIN }          # Admin only
    - { path: ^/dashboard, roles: ROLE_USER }        # Any authenticated user
    - { path: ^/, roles: ROLE_USER }                # Default: require auth
```

**Evaluation Order:**
1. Rules are checked top-to-bottom
2. First matching rule is applied
3. More specific paths should come first

## 🔄 6. How Everything Connects

### Login Flow:

1. User visits `/login` → `LoginController::login()`
2. Form submitted → Firewall intercepts POST to `/login`
3. Firewall validates credentials using `app_user_provider`
4. If valid → Creates session, redirects to `default_target_path`
5. If invalid → Redirects back to `/login` with error

### Access Control Flow:

1. User requests protected route (e.g., `/admin`)
2. Firewall checks if user is authenticated
3. If not → Redirects to `login_path` (`/login`)
4. If authenticated → Checks `access_control` rules
5. If user has required role → Access granted
6. If not → Access denied (403 Forbidden)

### Role Checking in Templates:

```twig
{# Check if user has a role #}
{% if is_granted('ROLE_ADMIN') %}
    {# Admin-only content #}
{% endif %}

{# Check if user is authenticated #}
{% if app.user %}
    {# User is logged in #}
{% endif %}
```

## 📝 7. Usage Examples

### Creating a Protected Route:

```php
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/my-route', name: 'app_my_route')]
#[IsGranted('ROLE_USER')]  // Requires authentication
public function myRoute(): Response
{
    // Only authenticated users can access this
}
```

### Admin-Only Route:

```php
#[Route('/admin-only', name: 'app_admin_only')]
#[IsGranted('ROLE_ADMIN')]  // Requires admin role
public function adminOnly(): Response
{
    // Only admins can access this
}
```

### Checking Roles in Controller:

```php
// Check if user has role
if ($this->isGranted('ROLE_ADMIN')) {
    // User is admin
}

// Get current user
$user = $this->getUser();
```

### Checking Roles in Twig:

```twig
{# Check role #}
{% if is_granted('ROLE_ADMIN') %}
    {# Admin content #}
{% endif %}

{# Get current user #}
{{ app.user.username }}
```

## 🔒 8. Security Best Practices

1. **Password Hashing**: Uses bcrypt/argon2i (auto-detected)
2. **CSRF Protection**: Enabled on login form
3. **Session Management**: Secure session handling
4. **Role-Based Access**: Granular permission control
5. **Lazy Loading**: Firewall uses lazy loading for performance

## 🚀 9. Testing the Implementation

### Test Login:

1. Visit `/login`
2. Enter username and password
3. Submit form
4. Should redirect to `/dashboard` on success

### Test Access Control:

1. **As regular user**: Can access `/dashboard`, cannot access `/admin`
2. **As admin**: Can access both `/dashboard` and `/admin`
3. **Not logged in**: Redirected to `/login` when accessing protected routes

### Test Logout:

1. Click logout button or visit `/logout`
2. Session is destroyed
3. Redirected to `/login`

## 📚 10. Additional Resources

- **Symfony Security Documentation**: https://symfony.com/doc/current/security.html
- **Security Component**: https://symfony.com/doc/current/components/security.html
- **Access Control**: https://symfony.com/doc/current/security.html#access-control

## ✅ Summary

This implementation provides:

- ✅ Complete firewall configuration
- ✅ Form-based authentication
- ✅ Role-based access control (ROLE_USER, ROLE_ADMIN)
- ✅ Protected routes with examples
- ✅ Login/logout functionality
- ✅ Role checking in templates
- ✅ Security best practices
- ✅ Symfony 6/7 compatible code

All files are ready to use and follow Symfony best practices!

