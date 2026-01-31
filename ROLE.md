Below is the **full practical usage guide** that shows EXACTLY how your system works:

✅ Assigning roles
✅ Assigning permissions
✅ Parent → child role inheritance
✅ User permission checks
✅ Role permission checks
✅ Using middleware
✅ Real-world examples for Admin & Recruiter systems

Everything below directly matches your current setup (Spatie + Parent Role Model + Custom Inheritance).

---

# **1️⃣ Assign Roles to Users**

-  composer require spatie/laravel-permission
-  php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

```php
$user = User::find(1);

// Assign multiple roles
$user->assignRole('admin');
$user->assignRole('sales_manager');
```

Remove roles:

```php
$user->removeRole('admin');
```

Sync roles:

```php
$user->syncRoles(['manager', 'cashier']);
```

Check roles:

```php
$user->hasRole('admin');           // true / false
$user->hasAnyRole(['manager']);    // true / false
$user->hasAllRoles(['recruiter']); // true / false
```

---

# **2️⃣ Assign Permissions to Roles**

```php
$role = Role::where('name', 'recruiter')->first();

$role->givePermissionTo([
    'create_job',
    'edit_job',
    'delete_job'
]);
```

Check permission:

```php
$role->hasPermissionTo('edit_job');   // true
```

---

# **3️⃣ Assign Permissions Directly to User (optional)**

```php
$user->givePermissionTo('publish_post');
```

---

# **4️⃣ Parent → Child Role Inheritance (Your Custom Feature)**

Your model supports this automatically.

Example role structure:

```
admin
 ├── sales_manager
 └── moderator

recruiter
 ├── manager
 └── cashier
```

### Example:

If **admin** has permission:

```php
admin → ['view_reports', 'manage_users']
```

And **sales_manager** has **no permissions**,
but has `parent_id = admin`.

Then:

```php
$user->assignRole('sales_manager');

$user->can('view_reports');     // TRUE (inherited)
$user->can('manage_users');      // TRUE (inherited)
```

This is exactly what your custom `hasPermissionTo()` method handles.

---

# **5️⃣ Checking Permissions (Your User Model Handles Inheritance)**

### Simple check:

```php
if ($user->can('edit_job')) {
    // allow
}
```

### Using the inherited tree:

```php
$user->can('manage_users');  // works even if permission is assigned to parent role
```

---

# **6️⃣ Protecting Routes Using Middleware**

### By role:

```php
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return 'Admin Only';
    });
});
```

### By permission:

```php
Route::middleware(['permission:edit_job'])->group(function () {
    Route::get('/jobs/edit', function () {
        return 'Can Edit Jobs';
    });
});
```

### Multiple roles:

```php
Route::middleware(['role:admin|recruiter'])->get('/panel', function () {
    return 'Admin or Recruiter';
});
```

---

# **7️⃣ Controller Example**

```php
public function updateJob(Request $request)
{
    if (!$request->user()->can('edit_job')) {
        return response()->json(['error' => 'Forbidden'], 403);
    }

    return 'Job updated!';
}
```

---

# **8️⃣ Full Real-Life Example (Matches Your Case)**

## ⚡ Scenario

You are a **Recruiter**.

Under recruiter you have:

* manager
* cashier

### Step 1 — Create roles:

```php
$recruiter = Role::create(['name' => 'recruiter']);
$manager   = Role::create(['name' => 'manager', 'parent_id' => $recruiter->id]);
$cashier   = Role::create(['name' => 'cashier', 'parent_id' => $recruiter->id]);
```

### Step 2 — Give Recruiter permissions:

```php
$recruiter->givePermissionTo([
    'post_job',
    'edit_job',
    'view_applicants'
]);
```

### Step 3 — Assign child role to a user:

```php
$user->assignRole('manager');
```

### Step 4 — Inheritance in action:

```php
$user->can('post_job');          // YES (inherited from recruiter)
$user->can('edit_job');          // YES (inherited)
$user->can('view_applicants');   // YES (inherited)
```

Manager does NOT need direct permissions — they flow from parent.

---

# **9️⃣ Admin Example**

Admin has:

* sales_manager
* moderator

Admin permissions:

```php
$admin->givePermissionTo([
    'manage_users',
    'view_reports',
    'manage_recruiters'
]);
```

Sales Manager (child role):

```php
$user->assignRole('sales_manager');

$user->can('manage_users');    // YES (inherited)
$user->can('view_reports');    // YES
```

---

