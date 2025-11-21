# Translation Migration Prompt Template

## Purpose
Use this prompt to migrate Laravel translations from JSON to organized PHP files with snake_case formatting.

---

## PROMPT FOR AI ASSISTANT

```
Task: Migrate Laravel translation system from JSON to PHP files with snake_case format and proper grouping

Requirements:
1. Analyze existing translations in lang/*.json files
2. Group translations logically by:
   - common.php (shared translations: navigation, buttons, general UI)
   - auth.php (authentication: login, register, passwords, verification)
   - profile.php (user profile: settings, updates, deletion)
   - dashboard.php (dashboard-specific content)
   - [module].php (feature-specific translations)

3. Convert all keys to snake_case format:
   - "Total Notes" → 'total_notes'
   - "Email Address" → 'email_address'
   - "You're logged in!" → 'you_are_logged_in'

4. Create PHP translation files in lang/en/ directory:
   ```php
   <?php

   return [
       'snake_case_key' => 'Translation Value',
       'another_key' => 'Another Value',
   ];
   ```

5. Update all Blade files to use new format:
   - Find: {{ __('Old String') }}
   - Replace: {{ __('file.snake_case_key') }}

6. Search patterns to find translations:
   - __('
   - @lang('
   - trans('

7. Test all changes:
   - Run php artisan test
   - Check all pages render correctly
   - Verify translations display properly

8. Format code:
   - Run ./vendor/bin/pint --dirty
   - Fix any style issues

9. Delete old JSON files after migration

10. Create documentation with:
    - List of all new translation files
    - Before/after examples
    - Migration guide for adding new translations
```

---

## Example Migration

### Before (JSON):
```json
{
    "Dashboard": "Dashboard",
    "Total Notes": "Total Notes",
    "Welcome, :name": "Welcome, :name"
}
```

### After (PHP - dashboard.php):
```php
<?php

return [
    'dashboard' => 'Dashboard',
    'total_notes' => 'Total Notes',
    'welcome_message' => 'Welcome, :name',
];
```

### Blade Update:
```blade
<!-- Before -->
{{ __('Dashboard') }}
{{ __('Total Notes') }}

<!-- After -->
{{ __('common.dashboard') }}
{{ __('dashboard.total_notes') }}
```

---

## Grouping Strategy

### common.php
- Navigation items
- Buttons (Save, Cancel, Submit)
- General actions (Edit, Delete, View)
- Shared labels

### auth.php
- Login/logout
- Registration
- Password reset/confirmation
- Email verification
- Authentication errors

### profile.php
- Profile information
- Password updates
- Account deletion
- User settings

### dashboard.php
- Statistics labels
- Dashboard-specific messages
- Widget titles

### [feature].php
- Module-specific translations
- Feature descriptions
- Help text

---

## Validation Checklist

- [ ] All JSON translations converted to PHP
- [ ] All keys use snake_case format
- [ ] All Blade files updated with dot notation
- [ ] Translation files organized by context
- [ ] All tests passing
- [ ] Code formatted with Pint
- [ ] Old JSON files deleted
- [ ] Documentation created
- [ ] No hardcoded strings remain in views

---

## Common Patterns

### Simple String
```php
'hello' => 'Hello',
```
```blade
{{ __('common.hello') }}
```

### With Placeholder
```php
'welcome_user' => 'Welcome, :name',
```
```blade
{{ __('common.welcome_user', ['name' => $user->name]) }}
```

### Pluralization
```php
'items_count' => '{0} No items|{1} One item|[2,*] :count items',
```
```blade
{{ trans_choice('common.items_count', $count) }}
```

### With HTML
```php
'terms_agreement' => 'I agree to the <a href=":url">terms</a>',
```
```blade
{!! __('auth.terms_agreement', ['url' => route('terms')]) !!}
```

---

## Testing Commands

```bash
# Format code
./vendor/bin/pint --dirty

# Run all tests
php artisan test

# Run specific test
php artisan test --filter=AuthTest

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## Notes

1. **Always preserve placeholders**: `:name`, `:count`, `:attribute`
2. **Keep consistency**: Use same naming conventions across files
3. **Document changes**: Update README with translation structure
4. **Test thoroughly**: Check all pages and features
5. **Backup first**: Commit before starting migration

---

## File Structure After Migration

```
lang/
├── en/
│   ├── common.php       # Shared translations
│   ├── auth.php         # Authentication
│   ├── profile.php      # User profile
│   ├── dashboard.php    # Dashboard
│   ├── validation.php   # Laravel validation messages
│   └── passwords.php    # Laravel password messages
└── [other-locales]/
    └── ...
```

---

## Expected Results

✅ Organized translation files by context
✅ Consistent snake_case naming
✅ Better IDE autocomplete
✅ Easier to maintain and scale
✅ All tests passing
✅ Clean, formatted code
✅ Complete documentation

