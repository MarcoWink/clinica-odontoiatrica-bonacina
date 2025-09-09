# 🏥 Istruzioni per Sviluppo Backend Clinica Odontoiatrica
## Guida Step-by-Step per Completare il Sistema

### 📋 Stato Attuale del Progetto

#### ✅ GIÀ IMPLEMENTATO
- **✅ Sistema di Autenticazione Completo**
  - Laravel Sanctum (API authentication)
  - Laravel Fortify (email verification, 2FA, password reset)
  - Spatie Laravel Permission (ruolo admin semplificato)
  - Dominio configurato: `http://clinica-odontoiatrica-bonacina.test/`

#### ❌ DA IMPLEMENTARE
Basandosi su `progetto_ai_clinica.md`, mancano tutte le funzionalità core del business.

---

## 🎯 PRIMO RILASCIO - Priorità Massima (01.10.2025)

### 📅 MODULO 1: Gestione Pazienti e Appuntamenti

#### 🔨 TASK 1.1: Creare Models e Migrazioni Base
```bash
# Modelli da creare:
php artisan make:model Patient -m
php artisan make:model Appointment -m  
php artisan make:model ConsentForm -m
php artisan make:model Communication -m
```

**Struttura Database Richiesta:**

**Tabella `patients`:**
- id, name, surname, email, phone, date_of_birth
- address, city, postal_code, tax_code
- medical_notes, allergies
- first_visit_completed, last_visit_date
- timestamps, soft_deletes

**Tabella `appointments`:**
- id, patient_id, appointment_type (enum: 'first_visit', 'hygiene')
- appointment_date, appointment_time, duration_minutes  
- status (enum: 'scheduled', 'confirmed', 'completed', 'cancelled')
- notes, reminder_sent_at, confirmation_sent_at
- timestamps

**Tabella `consent_forms`:**
- id, patient_id, appointment_id, type (enum: 'first_visit', 'surgical')
- form_data (JSON), signed_at, signature_path
- status (enum: 'sent', 'signed', 'expired')
- timestamps

**Tabella `communications`:**
- id, patient_id, type (enum: 'whatsapp', 'email', 'sms')
- message_type (enum: 'consent', 'reminder', 'confirmation', 'info')
- content, sent_at, delivered_at, read_at
- status, external_id (per WhatsApp)
- timestamps

#### 🔨 TASK 1.2: Creare Controllers API
```bash
php artisan make:controller Api/PatientController --api
php artisan make:controller Api/AppointmentController --api
php artisan make:controller Api/ConsentFormController --api
php artisan make:controller Api/CommunicationController --api
```

**Endpoint richiesti:**

**PatientController:**
- `GET /api/patients` - Lista pazienti con paginazione e ricerca
- `POST /api/patients` - Crea nuovo paziente 
- `GET /api/patients/{id}` - Dettagli paziente
- `PUT /api/patients/{id}` - Aggiorna paziente
- `DELETE /api/patients/{id}` - Elimina paziente (soft delete)

**AppointmentController:**
- `GET /api/appointments` - Lista appuntamenti con filtri data/tipo
- `POST /api/appointments` - Prenota appuntamento
- `GET /api/appointments/{id}` - Dettagli appuntamento
- `PUT /api/appointments/{id}` - Modifica appuntamento
- `POST /api/appointments/{id}/confirm` - Conferma appuntamento
- `DELETE /api/appointments/{id}` - Cancella appuntamento

#### 🔨 TASK 1.3: Creare Form Requests per Validazione
```bash
php artisan make:request StorePatientRequest
php artisan make:request UpdatePatientRequest
php artisan make:request StoreAppointmentRequest
php artisan make:request UpdateAppointmentRequest
```

#### 🔨 TASK 1.4: Creare Resources per API Response
```bash
php artisan make:resource PatientResource
php artisan make:resource AppointmentResource
php artisan make:resource ConsentFormResource
```

---

### 📱 MODULO 2: Sistema WhatsApp Business API

#### 🔨 TASK 2.1: Configurazione WhatsApp
```bash
# Installare package per WhatsApp
composer require netflie/whatsapp-cloud-api

# Creare service per WhatsApp
php artisan make:class Services/WhatsAppService
```

**Configurazione .env:**
```env
WHATSAPP_TOKEN=your_whatsapp_token
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id
WHATSAPP_VERSION=v17.0
WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_webhook_token
```

#### 🔨 TASK 2.2: Implementare Webhook WhatsApp
```bash
php artisan make:controller WebhookController
```

**Funzionalità richieste:**
- Ricevere stati di consegna messaggi
- Gestire risposte pazienti
- Validare signature webhook
- Logging completo delle interazioni

#### 🔨 TASK 2.3: Creare Jobs per Invio Automatico
```bash
php artisan make:job SendConsentFormJob
php artisan make:job SendAppointmentReminderJob
php artisan make:job SendAppointmentConfirmationJob
php artisan make:job SendFirstVisitInfoJob
```

---

### 📄 MODULO 3: Sistema Consensi Informati

#### 🔨 TASK 3.1: Gestione File PDF
```bash
# Installare package per PDF
composer require barryvdh/laravel-dompdf

# Creare service per gestione PDF
php artisan make:class Services/PdfService
```

#### 🔨 TASK 3.2: Template Consensi
**Creare template Blade per:**
- Consenso informato prima visita
- Consenso informato interventi chirurgici
- Informazioni prima visita

#### 🔨 TASK 3.3: Sistema Firma Digitale
```bash
php artisan make:controller ConsentSigningController
```

**Funzionalità:**
- Generazione link sicuri per firma
- Validazione OTP via SMS
- Storage sicuro documenti firmati
- Tracciabilità completa firme

---

### ⏰ MODULO 4: Sistema Automazioni e Scheduling

#### 🔨 TASK 4.1: Setup Queue System
```bash
# Configurare Redis per code
composer require predis/predis

# Creare job per automazioni
php artisan make:job ProcessAutomaticRemindersJob
```

**Configurazione .env:**
```env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

#### 🔨 TASK 4.2: Creare Command per Automazioni
```bash
php artisan make:command SendDailyReminders
php artisan make:command ProcessPendingConsents
```

#### 🔨 TASK 4.3: Configurare Task Scheduling
**In `app/Console/Kernel.php`:**
- Reminder giornalieri alle 9:00
- Controllo consensi scaduti alle 18:00
- Backup automatico database alle 2:00

---

## 🔧 CONFIGURAZIONI TECNICHE RICHIESTE

### 🗄️ Database Setup
```bash
# Se usando MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinica_bonacina
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 📁 Storage Configuration
```bash
# Configurare disk per documenti medici
php artisan storage:link

# Creare disk privato per consensi
# In config/filesystems.php aggiungere disk 'medical_documents'
```

### 🔒 Sicurezza GDPR
```bash
php artisan make:middleware AuditLog
php artisan make:middleware EncryptSensitiveData
```

---

## 🚀 SETUP INIZIALE NUOVA SESSIONE

### 📝 STEP 1: Verifica Ambiente
```bash
# Controllare che tutto funzioni
php artisan auth:test
php artisan route:list --path=api
composer show | grep -E "(sanctum|fortify|permission)"
```

### 📝 STEP 2: Primo Model da Implementare
**INIZIARE CON IL MODELLO PATIENT** - è il core del sistema

```bash
php artisan make:model Patient -m -f -s -r
```

**Implementare nell'ordine:**
1. ✅ Migrazione Patient con tutti i campi
2. ✅ Model con relationships e cast
3. ✅ Factory per test data
4. ✅ Seeder con pazienti di esempio
5. ✅ Controller API completo
6. ✅ Request classes per validazione
7. ✅ Resource per output API
8. ✅ Route API protette
9. ✅ Test automatizzati

### 📝 STEP 3: Struttura Response Standard
**Implementare Response Helper per API consistenti:**
```php
// app/Helpers/ApiResponse.php
class ApiResponse {
    public static function success($data, $message = 'Success', $code = 200)
    public static function error($message, $code = 400, $errors = null)
    public static function paginated($data, $message = 'Success')
}
```

---

## 🎯 PRIORITÀ DI SVILUPPO

### 🥇 SETTIMANA 1
1. **Models & Migrations** - Patient, Appointment (core business)
2. **Basic CRUD APIs** - Gestione pazienti e appuntamenti
3. **Validazione & Resources** - Input/Output sicuri

### 🥈 SETTIMANA 2  
1. **WhatsApp Integration** - Servizio e webhook base
2. **Consensi PDF** - Generazione e template
3. **Jobs & Queues** - Sistema asincrono

### 🥉 SETTIMANA 3
1. **Automazioni** - Reminder e notifiche
2. **Firma Digitale** - Sistema completo
3. **Testing & Refining** - Test e ottimizzazioni

---

## 📊 CRITERI DI SUCCESSO

### ✅ PRIMO RILASCIO COMPLETO QUANDO:
- [x] Paziente può essere registrato via API
- [x] Appuntamento può essere prenotato (prima visita/igiene)
- [x] Sistema invia automaticamente consenso via WhatsApp
- [x] Paziente può firmare consenso digitalmente
- [x] Sistema invia reminder automatici
- [x] Conferme appuntamento gestite automaticamente
- [x] Tutto loggato per audit GDPR

### 🔍 TESTING REQUIREMENTS
- Unit test per ogni model
- Feature test per ogni endpoint API
- Integration test per WhatsApp webhook
- Performance test per automazioni

---

## 🚨 NOTE IMPORTANTI

### 🔐 Sicurezza
- Ogni endpoint deve verificare autenticazione
- Dati sensibili sempre crittografati
- Log di audit per ogni operazione
- Backup automatici configurati

### 📱 WhatsApp Business API
- Necessario account Business verificato
- Webhook deve gestire tutti gli stati
- Rate limiting rispettato (1000 msg/sec)
- Template messaggi pre-approvati da Meta

### 🏥 Compliance Medica
- Conservazione dati per 7 anni
- Pseudonimizzazione dati GDPR
- Consent management completo
- Audit trail non modificabile

---

**🎯 OBIETTIVO: Sistema completamente funzionale per il primo rilascio entro 01.10.2025**

*Questo documento serve come roadmap completa per lo sviluppo del backend. Iniziare sempre dal modello Patient e procedere incrementalmente.*
