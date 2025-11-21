# 🌐 Translation System Documentation

## Overview

This Laravel application uses a comprehensive PHP-based translation system with **341+ translation keys** organized across 6 translation files, all following snake_case naming convention.

---

## 📁 Translation Files Structure

```
lang/en/
├── common.php      25 keys   General application strings
├── auth.php        20 keys   Authentication & authorization
├── profile.php     20 keys   User profile management
├── dashboard.php   14 keys   Dashboard statistics
├── home.php        70 keys   Welcome/landing page
└── filament.php   191 keys   Admin panel (Filament)
                   ─────────
                   341 keys   TOTAL
```

---

## 🎯 Translation File Usage

### `common.php` - General Application Strings
**Purpose**: Shared UI elements, navigation, common actions

**Usage Examples**:
```php
__('common.dashboard')      // "Dashboard"
__('common.profile')        // "Profile"
__('common.log_in')         // "Log in"
__('common.save')           // "Save"
__('common.cancel')         // "Cancel"
```

**Common Keys**:
- Navigation: `dashboard`, `profile`, `log_in`, `log_out`
- Actions: `save`, `cancel`, `confirm`, `delete`
- Form fields: `name`, `email`, `password`

---

### `auth.php` - Authentication
**Purpose**: Login, registration, password reset, email verification

**Usage Examples**:
```php
__('auth.failed')                              // "These credentials do not match..."
__('auth.forgot_your_password_no_problem')     // "Forgot your password? No problem..."
__('auth.password')                            // "Password provided is incorrect"
```

**Key Sections**:
- Login messages
- Registration flow
- Password reset
- Email verification
- Confirmation prompts

---

### `profile.php` - Profile Management
**Purpose**: User profile updates, password changes, account deletion

**Usage Examples**:
```php
__('profile.profile_information')              // "Profile Information"
__('profile.update_password')                  // "Update Password"
__('profile.delete_account')                   // "Delete Account"
```

**Key Sections**:
- Profile information
- Password management
- Account deletion
- Verification emails

---

### `dashboard.php` - Dashboard Statistics
**Purpose**: Dashboard page content and statistics

**Usage Examples**:
```php
__('dashboard.total_notes')                    // "Total Notes"
__('dashboard.pinned_notes')                   // "Pinned Notes"
__('dashboard.no_notes')                       // "No notes"
```

**Key Sections**:
- Statistics labels
- Recent activity
- Categories and tags
- Empty states

---

### `home.php` - Welcome Page
**Purpose**: Marketing/landing page content

**Usage Examples**:
```php
__('home.your_ultimate_note_taking')           // "Your Ultimate Note Taking..."
__('home.start_free_today')                    // "Start Free Today"
__('home.comprehensive_features')              // "Comprehensive Features"
```

**Key Sections**:
- Hero section
- Feature descriptions
- Benefits
- Call-to-actions

---

### `filament.php` - Admin Panel (Largest File)
**Purpose**: Filament admin panel components (191 keys, 236 lines)

**Organization**:
```php
// Widgets (106 keys)
'recent_notes_heading' => 'Recent Notes',
'reminders_heading' => 'Reminders',
'activity_graph_heading' => 'Activity Graph',

// Dashboard Page (20 keys)
'dashboard_navigation_label' => 'Dashboard',
'configure_widgets_button' => 'Configure Widgets',

// Resources (85 keys)
'notes_navigation_label' => 'Notes',
'tags_navigation_label' => 'Tags',
'categories_navigation_label' => 'Categories',
```

**Key Sections**:
1. **Widgets** (8 widgets):
   - QuickCreateNote, RecentNotes, Reminders
   - PopularTags, NotesStats, ActivityGraph
   - CategoryDistribution, Achievements

2. **Dashboard Page**:
   - Navigation labels
   - Widget configuration
   - Greeting messages

3. **Resources** (3 resources):
   - TagResource (23 keys)
   - CategoryResource (40 keys)
   - NoteResource (72 keys)

---

## 🔑 Translation Key Naming Convention

### Snake_case Format
All keys use `snake_case` for consistency:

```php
✅ CORRECT:
'note_title_label'
'category_name_placeholder'
'delete_note_heading'
'note_created_notification'

❌ INCORRECT:
'noteTitleLabel'           // camelCase
'note-title-label'         // kebab-case
'NOTE_TITLE_LABEL'         // SCREAMING_SNAKE_CASE
'NoteTitle'                // PascalCase
```

### Naming Patterns

**Labels**: `{feature}_{field}_label`
```php
'note_title_label'         // "Title"
'category_name_label'      // "Name"
'tag_slug_label'          // "Slug"
```

**Placeholders**: `{feature}_{field}_placeholder`
```php
'note_title_placeholder'           // "Enter note title..."
'category_name_placeholder'        // "For example: Work, Personal..."
'tag_name_placeholder'            // "Enter tag name..."
```

**Actions**: `{action}_action` or `{action}_{object}_action`
```php
'pin_action'                      // "Pin"
'archive_action'                  // "Archive"
'change_category_action'          // "Change Category"
```

**Notifications**: `{object}_{action}_notification`
```php
'note_pinned_notification'        // "Note pinned"
'category_changed_notification'   // "Category changed"
'note_duplicated_notification'    // "Note duplicated"
```

**Headings**: `{action}_{object}_heading`
```php
'delete_note_heading'             // "Delete Note?"
'archive_note_heading'            // "Archive Note?"
'delete_categories_heading'       // "Delete Selected Categories?"
```

---

## 💡 Usage Examples

### Basic Translation
```php
// In Blade views
{{ __('common.dashboard') }}
{{ __('auth.log_in') }}

// In PHP code
__('filament.note_created_notification')
```

### Translation with Parameters
```php
// Translation file
'welcome_message' => 'Welcome, :name!',

// Usage
__('common.welcome_message', ['name' => $user->name])
// Output: "Welcome, John!"
```

### Pluralization
```php
// Translation file
'notes_count' => '{0} No notes|{1} :count note|[2,*] :count notes',

// Usage
trans_choice('dashboard.notes_count', $count, ['count' => $count])
```

### In Filament Components
```php
// Form fields
TextInput::make('title')
    ->label(__('filament.note_title_label'))
    ->placeholder(__('filament.note_title_placeholder'))

// Actions
Action::make('delete')
    ->label(__('filament.delete_action'))
    ->modalHeading(__('filament.delete_note_heading'))
    ->modalDescription(__('filament.delete_note_description'))

// Notifications
Notification::make()
    ->title(__('filament.note_created_notification'))
    ->body(__('filament.note_created_body'))
    ->send()
```

---

## 🔍 Finding Translation Keys

### By Feature Area
```bash
# Widget translations
grep "recent_notes" lang/en/filament.php
grep "reminders" lang/en/filament.php

# Resource translations
grep "note_" lang/en/filament.php
grep "category_" lang/en/filament.php
grep "tag_" lang/en/filament.php
```

### By Type
```bash
# All labels
grep "_label" lang/en/filament.php

# All actions
grep "_action" lang/en/filament.php

# All notifications
grep "_notification" lang/en/filament.php

# All headings
grep "_heading" lang/en/filament.php
```

---

## 🌍 Adding New Languages

To add support for another language (e.g., Russian):

### 1. Create Language Directory
```bash
mkdir lang/ru
```

### 2. Copy Translation Files
```bash
cp lang/en/common.php lang/ru/common.php
cp lang/en/auth.php lang/ru/auth.php
cp lang/en/profile.php lang/ru/profile.php
cp lang/en/dashboard.php lang/ru/dashboard.php
cp lang/en/home.php lang/ru/home.php
cp lang/en/filament.php lang/ru/filament.php
```

### 3. Translate Content
```php
// lang/ru/common.php
return [
    'dashboard' => 'Панель управления',
    'profile' => 'Профиль',
    'log_in' => 'Войти',
    // ... etc
];
```

### 4. Set Application Locale
```php
// In config/app.php
'locale' => 'ru',

// Or dynamically in code
App::setLocale('ru');

// Or per-user preference
session(['locale' => $user->preferred_language]);
```

---

## 🛠️ Maintenance Guidelines

### Adding New Keys

**1. Choose the Right File**:
- General UI → `common.php`
- Auth/Login → `auth.php`
- User Profile → `profile.php`
- Dashboard Stats → `dashboard.php`
- Landing Page → `home.php`
- Admin Panel → `filament.php`

**2. Follow Naming Convention**:
```php
// Use snake_case
// Be descriptive but concise
// Group related keys together

// Good
'note_title_label' => 'Title',
'note_title_placeholder' => 'Enter note title...',
'note_created_notification' => 'Note created!',

// Bad
'title' => 'Title',                    // Too generic
'noteTitleLabel' => 'Title',          // Wrong case
'the_title_for_notes' => 'Title',     // Too verbose
```

**3. Organize by Context**:
```php
// Group related translations with comments
return [
    // Widget: Recent Notes
    'recent_notes_heading' => 'Recent Notes',
    'recent_notes_description' => '5 recently updated notes',
    'view_all_notes' => 'View All Notes',
    
    // Widget: Reminders
    'reminders_heading' => 'Reminders',
    'reminder_label' => 'Reminder',
    // ...
];
```

### Updating Existing Keys

**IMPORTANT**: Changing a key name requires updating all usages:

```bash
# 1. Search for all usages
grep -r "old_key_name" app/
grep -r "old_key_name" resources/

# 2. Update translation file
# Change key in lang/en/*.php

# 3. Update all usages
# Replace __('file.old_key_name') with __('file.new_key_name')

# 4. Test
php artisan test
```

---

## ✅ Quality Checklist

When adding or modifying translations:

- [ ] Use snake_case naming
- [ ] Add to correct translation file
- [ ] Include descriptive comments
- [ ] Keep translations concise
- [ ] Test in UI/browser
- [ ] Run `vendor/bin/pint` to format
- [ ] Run tests to verify
- [ ] Update documentation if needed

---

## 📚 Additional Resources

### Laravel Translation Documentation
- [Laravel Localization](https://laravel.com/docs/localization)
- [Translation Strings](https://laravel.com/docs/localization#retrieving-translation-strings)
- [Pluralization](https://laravel.com/docs/localization#pluralization)

### Filament Documentation
- [Filament Translations](https://filamentphp.com/docs/support/translations)
- [Filament Forms](https://filamentphp.com/docs/forms)
- [Filament Tables](https://filamentphp.com/docs/tables)

### Project Documentation
- `TRANSLATION_MIGRATION_SUMMARY.md` - Original migration details
- `TRANSLATION_MIGRATION_PROMPT.md` - Reusable template
- `FILAMENT_COMPLETE_MIGRATION.md` - Filament migration
- `TRANSLATION_MIGRATION_FINAL_REPORT.md` - Complete summary

---

## 🎉 Summary

**Current Status**:
- ✅ 341 translation keys
- ✅ 6 translation files
- ✅ 0 hardcoded strings
- ✅ Snake_case convention
- ✅ Production ready

**Supported Languages**:
- English (en) - ✅ Complete

**Ready for Expansion**:
- Russian (ru) - Can be added
- Spanish (es) - Can be added
- Any other language - Infrastructure ready

---

**Last Updated**: November 21, 2025  
**Status**: ✅ Production Ready

