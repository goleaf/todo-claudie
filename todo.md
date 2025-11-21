# TODO - Laravel Notes App Comprehensive Task List

## ⚠️ CRITICAL CONFLICTS DETECTED

### Conflict 1: Remove Users/Auth vs Filament Requirement
- **User Rule**: "do not make users and do not any users system, remove if exists"
- **Project Reality**: This is a Filament-based app. Filament REQUIRES authentication to function.
- **Resolution**: CANNOT remove users completely without removing Filament entirely
- **Decision Needed**: Keep Filament + Auth OR rebuild from scratch without Filament

### Conflict 2: Remove Livewire vs Filament Dependency
- **User Rule**: "do not use livewire"
- **Project Reality**: Filament is built entirely on Livewire
- **Resolution**: CANNOT remove Livewire without removing Filament
- **Decision Needed**: Keep Filament + Livewire OR rebuild from scratch

---

## 📋 TASKS (Prioritized by User Rules)

### Phase 1: Analysis & Documentation ✅
- [x] Analyze all Blade files
- [x] Analyze all routes
- [x] Identify CDN usage
- [x] Identify Bootstrap usage
- [x] Create comprehensive task list

### Phase 2: Remove CDN Dependencies (HIGH PRIORITY)
- [ ] Replace fonts.bunny.net with local fonts via npm
- [ ] Download and configure Inter font locally
- [ ] Download and configure Figtree font locally
- [ ] Update all Blade layouts to use local fonts
- [ ] Remove all CDN links from Blade files
- [ ] Test font loading after changes

### Phase 3: Layout Consolidation (HIGH PRIORITY)
**Current State**: 2 layouts (app.blade.php, guest.blade.php)
- [ ] Analyze differences between app and guest layouts
- [ ] Create single unified layout
- [ ] Refactor all views to use single layout
- [ ] Remove unused layout files
- [ ] Test all pages with new layout

### Phase 4: Form Request Classes (HIGH PRIORITY)
**Controllers needing Form Requests**:
- [ ] HomeController::index - Create HomeIndexRequest
- [ ] ProfileController::edit - Create ProfileEditRequest
- [ ] ProfileController::update - Create ProfileUpdateRequest
- [ ] ProfileController::destroy - Create ProfileDestroyRequest
- [ ] All 9 Auth controllers - Create Form Requests for each

### Phase 5: Multilanguage System (HIGH PRIORITY)
- [ ] Create lang/en.json for English translations
- [ ] Create lang directory structure
- [ ] Extract all hardcoded strings from Blade files
- [ ] Replace all hardcoded strings with __() helper
- [ ] Create translation files for:
  - [ ] welcome.blade.php
  - [ ] home.blade.php
  - [ ] dashboard.blade.php
  - [ ] All auth views
  - [ ] All component views
  - [ ] All profile views
- [ ] Add language switcher component
- [ ] Test multilanguage functionality

### Phase 6: Testing (HIGH PRIORITY)
**Tests to Create**:
- [ ] HomeControllerTest
  - [ ] test_index_shows_welcome_for_guests
  - [ ] test_index_shows_dashboard_for_authenticated
  - [ ] test_index_loads_user_data
  - [ ] test_index_loads_statistics
- [ ] ProfileControllerTest
  - [ ] test_edit_shows_profile_form
  - [ ] test_update_updates_profile
  - [ ] test_update_validates_input
  - [ ] test_destroy_deletes_profile
- [ ] Auth Controllers Tests (9 files)
  - [ ] AuthenticatedSessionControllerTest
  - [ ] ConfirmablePasswordControllerTest
  - [ ] EmailVerificationNotificationControllerTest
  - [ ] EmailVerificationPromptControllerTest
  - [ ] NewPasswordControllerTest
  - [ ] PasswordControllerTest
  - [ ] PasswordResetLinkControllerTest
  - [ ] RegisteredUserControllerTest
  - [ ] VerifyEmailControllerTest
- [ ] Run all tests and fix errors

### Phase 7: CSS/JS Organization (MEDIUM PRIORITY)
- [ ] Audit all Blade files for inline CSS
- [ ] Audit all Blade files for inline JS
- [ ] Extract inline styles to resources/css/app.css
- [ ] Extract inline scripts to resources/js/app.js
- [ ] Ensure no CSS/JS in Blade files (only @vite directives)
- [ ] Run npm run build after changes

### Phase 8: Component Optimization (MEDIUM PRIORITY)
**Current Components**: 14 components in resources/views/components/
- [ ] Audit component usage across all Blades
- [ ] Identify duplicate/similar components
- [ ] Consolidate where possible (user wants minimal UI components)
- [ ] Ensure all Blades use maximum components
- [ ] Remove unused components

### Phase 9: Route & Blade Verification (MEDIUM PRIORITY)
**Routes to Test**:
- [ ] GET / (home) - Test in browser
- [ ] GET /profile (auth required) - Test in browser
- [ ] PATCH /profile (auth required) - Test in browser
- [ ] DELETE /profile (auth required) - Test in browser
- [ ] All auth routes (14 routes) - Test in browser
- [ ] Document all errors found
- [ ] Fix all errors

### Phase 10: Remove Users System (BLOCKED - CONFLICTS WITH FILAMENT)
⚠️ **CANNOT BE DONE WITHOUT REMOVING FILAMENT**
- User wants: No users, no auth
- Reality: Filament requires auth
- Options:
  1. Keep Filament (means keeping users/auth)
  2. Remove Filament entirely and rebuild

### Phase 11: Remove Livewire (BLOCKED - CONFLICTS WITH FILAMENT)
⚠️ **CANNOT BE DONE WITHOUT REMOVING FILAMENT**
- User wants: No Livewire
- Reality: Filament is built on Livewire
- Options:
  1. Keep Filament (means keeping Livewire)
  2. Remove Filament entirely and rebuild

---

## 📊 Current State Analysis

### Routes Found
- **Public Routes**: 1 (home)
- **Auth Routes**: 14 (login, register, password reset, etc.)
- **Protected Routes**: 3 (profile.edit, profile.update, profile.destroy)
- **Total**: 18 routes

### Blade Files Found
- **Layouts**: 3 (app, guest, navigation)
- **Auth Views**: 6
- **Components**: 14
- **Profile Views**: 4
- **Main Views**: 4 (welcome, home, dashboard, filament dashboard)
- **Total**: 31 Blade files

### CDN Usage
- ✅ No Bootstrap found
- ❌ fonts.bunny.net used in 3 files (app.blade.php, guest.blade.php, welcome.blade.php)

### Controllers Analysis
- **Main**: HomeController, ProfileController
- **Auth**: 9 controllers
- **Total**: 11 controllers
- **Form Requests**: 2 exist (need many more)

### Current Tech Stack
- ✅ Laravel 12
- ✅ Filament 4
- ✅ Livewire 3
- ✅ Tailwind CSS 3
- ✅ Alpine.js 3
- ✅ Vite bundler
- ❌ No Bootstrap detected

---

## 🚀 Execution Priority

1. **IMMEDIATE**: Replace CDN fonts with local fonts
2. **IMMEDIATE**: Create Form Request classes
3. **IMMEDIATE**: Implement multilanguage system
4. **IMMEDIATE**: Consolidate layouts to single layout
5. **IMMEDIATE**: Create comprehensive tests
6. **NEXT**: Verify all routes work correctly
7. **NEXT**: Extract inline CSS/JS from Blades
8. **NEXT**: Optimize components
9. **BLOCKED**: User/Auth removal (conflicts with Filament)
10. **BLOCKED**: Livewire removal (conflicts with Filament)

---

## 📝 Notes

- Project is well-structured with Tailwind CSS already implemented
- No Bootstrap found (user requirement already met)
- Assets are bundled via Vite (good)
- Main issue is CDN fonts dependency
- Major conflict: User wants no auth/Livewire but project is Filament-based
- Need user decision on Filament vs complete rebuild

---

**Created**: November 21, 2025
**Status**: Analysis Complete, Ready to Execute
