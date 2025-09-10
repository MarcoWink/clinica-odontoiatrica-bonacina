
```
main
├─ .editorconfig
├─ .nvmrc
├─ README.md
├─ TREE.md
├─ app
│  ├─ Actions
│  │  └─ Fortify
│  │     ├─ CreateNewUser.php
│  │     ├─ PasswordValidationRules.php
│  │     ├─ ResetUserPassword.php
│  │     ├─ UpdateUserPassword.php
│  │     └─ UpdateUserProfileInformation.php
│  ├─ Console
│  │  └─ Commands
│  │     └─ TestAuthSystem.php
│  ├─ Helpers
│  │  └─ ApiResponse.php
│  ├─ Http
│  │  ├─ Controllers
│  │  │  ├─ Api
│  │  │  │  ├─ AppointmentController.php
│  │  │  │  ├─ AuthController.php
│  │  │  │  ├─ CommunicationController.php
│  │  │  │  ├─ ConsentFormController.php
│  │  │  │  └─ PatientController.php
│  │  │  ├─ Controller.php
│  │  │  └─ PatientController.php
│  │  ├─ Middleware
│  │  │  └─ CheckPermission.php
│  │  ├─ Requests
│  │  │  ├─ StoreAppointmentRequest.php
│  │  │  ├─ StorePatientRequest.php
│  │  │  ├─ UpdateAppointmentRequest.php
│  │  │  └─ UpdatePatientRequest.php
│  │  └─ Resources
│  │     ├─ AppointmentResource.php
│  │     ├─ ConsentFormResource.php
│  │     └─ PatientResource.php
│  ├─ Models
│  │  ├─ Appointment.php
│  │  ├─ Communication.php
│  │  ├─ ConsentForm.php
│  │  ├─ Patient.php
│  │  └─ User.php
│  └─ Providers
│     ├─ AppServiceProvider.php
│     └─ FortifyServiceProvider.php
├─ artisan
├─ bootstrap
│  ├─ app.php
│  ├─ cache
│  │  ├─ packages.php
│  │  └─ services.php
│  └─ providers.php
├─ composer.json
├─ composer.lock
├─ config
│  ├─ app.php
│  ├─ auth.php
│  ├─ cache.php
│  ├─ database.php
│  ├─ filesystems.php
│  ├─ fortify.php
│  ├─ logging.php
│  ├─ mail.php
│  ├─ permission.php
│  ├─ queue.php
│  ├─ sanctum.php
│  ├─ services.php
│  └─ session.php
├─ database
│  ├─ factories
│  │  ├─ PatientFactory.php
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 0001_01_01_000000_create_users_table.php
│  │  ├─ 0001_01_01_000001_create_cache_table.php
│  │  ├─ 0001_01_01_000002_create_jobs_table.php
│  │  ├─ 2025_09_09_110845_create_personal_access_tokens_table.php
│  │  ├─ 2025_09_09_110908_add_two_factor_columns_to_users_table.php
│  │  ├─ 2025_09_09_110930_create_permission_tables.php
│  │  ├─ 2025_09_09_114052_create_patients_table.php
│  │  ├─ 2025_09_09_114126_create_appointments_table.php
│  │  ├─ 2025_09_09_114129_create_consent_forms_table.php
│  │  └─ 2025_09_09_114130_create_communications_table.php
│  └─ seeders
│     ├─ DatabaseSeeder.php
│     ├─ PatientSeeder.php
│     └─ RolesAndPermissionsSeeder.php
├─ docs
│  ├─ authentication_implementation_plan.md
│  ├─ backend_development_instructions.md
│  ├─ frontend_restyling_guide.md
│  └─ progetto_ai_clinica.md
├─ package-lock.json
├─ package.json
├─ phpunit.xml
├─ postcss.config.js
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ App.vue
│  │  ├─ app.js
│  │  ├─ bootstrap.js
│  │  ├─ components
│  │  │  └─ ui
│  │  │     ├─ AppointmentCard.vue
│  │  │     ├─ Button.vue
│  │  │     ├─ LoadingSpinner.vue
│  │  │     ├─ Notification.vue
│  │  │     ├─ PatientCard.vue
│  │  │     └─ StatCard.vue
│  │  ├─ layouts
│  │  │  └─ MainLayout.vue
│  │  ├─ router
│  │  │  └─ index.js
│  │  ├─ services
│  │  │  ├─ animations.service.js
│  │  │  ├─ api.js
│  │  │  ├─ appointment.service.js
│  │  │  ├─ auth.service.js
│  │  │  └─ patient.service.js
│  │  ├─ stores
│  │  │  ├─ appointments.js
│  │  │  ├─ auth.js
│  │  │  └─ patients.js
│  │  └─ views
│  │     ├─ Dashboard.vue
│  │     ├─ Login.vue
│  │     ├─ appointments
│  │     │  └─ AppointmentCalendar.vue
│  │     └─ patients
│  │        ├─ PatientDetail.vue
│  │        └─ PatientList.vue
│  └─ views
│     ├─ app.blade.php
│     └─ welcome.blade.php
├─ routes
│  ├─ api.php
│  ├─ console.php
│  └─ web.php
├─ tailwind.config.js
├─ tests
│  ├─ Feature
│  │  └─ ExampleTest.php
│  ├─ TestCase.php
│  └─ Unit
│     └─ ExampleTest.php
└─ vite.config.js

```