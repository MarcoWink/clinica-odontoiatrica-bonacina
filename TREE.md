
```
clinica-odontoiatrica-bonacina
├─ .editorconfig
├─ .nvmrc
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
│  ├─ Http
│  │  ├─ Controllers
│  │  │  ├─ Api
│  │  │  │  └─ AuthController.php
│  │  │  └─ Controller.php
│  │  └─ Middleware
│  │     └─ CheckPermission.php
│  ├─ Models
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
│  ├─ database.sqlite
│  ├─ factories
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 0001_01_01_000000_create_users_table.php
│  │  ├─ 0001_01_01_000001_create_cache_table.php
│  │  ├─ 0001_01_01_000002_create_jobs_table.php
│  │  ├─ 2025_09_09_110845_create_personal_access_tokens_table.php
│  │  ├─ 2025_09_09_110908_add_two_factor_columns_to_users_table.php
│  │  └─ 2025_09_09_110930_create_permission_tables.php
│  └─ seeders
│     ├─ DatabaseSeeder.php
│     └─ RolesAndPermissionsSeeder.php
├─ docs
│  ├─ authentication_implementation_plan.md
│  ├─ authentication_system_status.md
│  ├─ domain_configuration_summary.md
│  └─ progetto_ai_clinica.md
├─ package-lock.json
├─ package.json
├─ phpunit.xml
├─ public
│  ├─ .htaccess
│  ├─ favicon.ico
│  ├─ index.php
│  └─ robots.txt
├─ README.md
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ app.js
│  │  └─ bootstrap.js
│  └─ views
│     └─ welcome.blade.php
├─ routes
│  ├─ api.php
│  ├─ console.php
│  └─ web.php
├─ storage
│  ├─ app
│  │  ├─ private
│  │  └─ public
│  ├─ framework
│  │  ├─ cache
│  │  │  └─ data
│  │  ├─ sessions
│  │  ├─ testing
│  │  └─ views
│  │     ├─ 0945ec0b254a38b19b57ba689051dc20.php
│  │     ├─ 1e858dedb8a606862ed71fe6ad7045b3.php
│  │     ├─ 2d35f94f600e6639f2cb1d53f711f42b.php
│  │     ├─ 396d694cfa45c032c1152b3ec14a9b9a.php
│  │     ├─ 40f61e1abc441085bbc7e393e47cca51.php
│  │     ├─ 44c490a7be76a3c10feecdf3a96c2cdd.php
│  │     ├─ 4a6d58ec77fc5e802ee20ad6c2abee20.php
│  │     ├─ 54903f41b1c9ab9091dcfa26ec2fed2f.php
│  │     ├─ 5c4017cb2b265564286fa813a33b0ece.php
│  │     ├─ 6107c2fdd57ccd9a2123b607f7ddfc5b.php
│  │     ├─ 6682f8053ca6e27c5c49c45eb7d2709a.php
│  │     ├─ 82b7902ab84ca482f35b15523d631592.php
│  │     ├─ 9da4a49f6d64a62cc48f753d013ac10f.php
│  │     ├─ a7d7407900bd3fbf53b7abfc84f0016d.php
│  │     ├─ afdc336800bb36abade2e90357f4fc9c.php
│  │     ├─ b69ad998390ddc0e78630f662d3dcd4c.php
│  │     ├─ bdeaa6ab281caacb55138514e48a7449.php
│  │     └─ debf0af3524c110c5dd173c586d98c91.php
│  └─ logs
├─ tests
│  ├─ Feature
│  │  └─ ExampleTest.php
│  ├─ TestCase.php
│  └─ Unit
│     └─ ExampleTest.php
└─ vite.config.js

```