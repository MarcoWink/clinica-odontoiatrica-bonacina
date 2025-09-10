# Zapier Integration Setup Guide

## 📋 Panoramica

Questa implementazione fornisce un servizio completo per l'integrazione bidirezionale tra Laravel e Zapier, specificamente progettato per il sistema di gestione della clinica dentale.

## 🚀 Funzionalità Implementate

### ✅ Servizi Core
- **AbstractIntegrationService** - Servizio base astratto per tutte le integrazioni
- **ZapierService** - Servizio principale per gestire comunicazioni con Zapier
- **ZapierLog Model** - Modello per logging completo delle attività
- **SendZapierWebhook Job** - Job asincrono per invio webhook

### ✅ Controller API
- **ZapierWebhookController** - Riceve webhook da Zapier
- **ZapierTestController** - Testing e debugging

### ✅ Sistema Eventi
- **Eventi Outgoing**: PatientCreated, AppointmentScheduled, etc.
- **Eventi Incoming**: ZapierEventReceived
- **Listener**: SendToZapier, LogZapierActivity

### ✅ Testing e Debug
- **Comando Artisan**: `zapier:test`
- **API Test Endpoints**: `/api/zapier/test/*`
- **Logging dedicato**: Channel `zapier`

## 🔧 Configurazione

### 1. Environment Variables

Aggiungi al tuo `.env`:

```env
# Base Laravel Configuration
APP_URL=http://localhost:8000

# Ngrok Configuration (for local testing with external webhooks)  
NGROK_URL=https://41b5402bf6bd.ngrok-free.app
NGROK_ENABLED=true

# Zapier Integration
ZAPIER_ENABLED=true
ZAPIER_VALIDATION_TOKEN=your-secret-token-here
ZAPIER_BASE_WEBHOOK_URL=https://hooks.zapier.com/hooks/catch/
ZAPIER_LOG_LEVEL=info
ZAPIER_QUEUE_ENABLED=true
ZAPIER_RATE_LIMIT_ENABLED=true

# Webhook URLs specifici (da configurare in Zapier)
ZAPIER_PATIENT_WEBHOOK=https://hooks.zapier.com/hooks/catch/12345678/abcdef/
ZAPIER_APPOINTMENT_WEBHOOK=https://hooks.zapier.com/hooks/catch/12345678/abcdef/
```

### 1.1 Setup Ngrok per Testing Locale

```bash
# 1. Avvia Laravel sulla porta che ngrok si aspetta
php artisan serve --port=5174

# 2. In un altro terminale, avvia ngrok
ngrok http http://localhost:5174

# 3. Copia l'URL fornito da ngrok e aggiornalo nel .env
NGROK_URL=https://your-new-ngrok-url.ngrok-free.app
```

> **💡 Gestione URL Dinamica**: Il sistema utilizzerà automaticamente l'URL ngrok in ambiente `local` quando `NGROK_ENABLED=true`.

### 2. Database Setup

Esegui le migration:

```bash
php artisan migrate
```

### 3. Queue Setup

Assicurati che il sistema di code sia configurato:

```bash
php artisan queue:work
```

## 📡 API Endpoints

### Webhook Pubblici (da Zapier)
- `POST /api/zapier/webhook` - Webhook principale
- `POST /api/zapier/webhook/{eventType}` - Webhook specifici per evento
- `GET /api/zapier/health` - Health check

### Endpoint Test (Autenticati)
- `GET /api/zapier/test/send-patient` - Test invio paziente
- `GET /api/zapier/test/send-appointment` - Test invio appuntamento
- `GET /api/zapier/test/fire-events` - Test eventi Laravel
- `GET /api/zapier/test/status` - Status integrazione
- `GET /api/zapier/logs` - Visualizza log

## 🧪 Testing

### 1. Comando Artisan

```bash
# Test completo interattivo
php artisan zapier:test

# Test specifici
php artisan zapier:test --webhook=patient
php artisan zapier:test --webhook=appointment
php artisan zapier:test --webhook=event

# Con URL personalizzato
php artisan zapier:test --webhook=patient --url=https://webhook.site/unique-id
```

### 2. API Testing

```bash
# Test invio paziente
curl -H "Authorization: Bearer YOUR_TOKEN" \
     -X GET http://localhost:8000/api/zapier/test/send-patient

# Test status
curl -H "Authorization: Bearer YOUR_TOKEN" \
     -X GET http://localhost:8000/api/zapier/test/status
```

### 3. Test Eventi Laravel

```php
use App\Events\Zapier\PatientCreated;
use App\Models\Patient;

// Crea paziente
$patient = Patient::create([...]);

// Trigger evento (invierà webhook automaticamente)
event(new PatientCreated($patient));
```

## 🔄 Flussi di Integrazione

### Outgoing (Laravel → Zapier)

1. **Evento Laravel viene triggerato**
   ```php
   event(new PatientCreated($patient));
   ```

2. **Listener cattura l'evento**
   - `SendToZapier` listener processa l'evento
   - Trasforma i dati per Zapier
   - Invia webhook (sync o async)

3. **ZapierService gestisce l'invio**
   - Valida configurazione
   - Trasforma dati secondo mapping
   - Invia HTTP request a Zapier
   - Logga risultato

### Incoming (Zapier → Laravel)

1. **Zapier invia webhook**
   ```
   POST /api/zapier/webhook
   ```

2. **ZapierWebhookController riceve**
   - Valida autenticazione
   - Verifica signature (se abilitata)
   - Rate limiting

3. **ZapierService processa**
   - Valida payload
   - Trasforma dati
   - Trigger azioni interne Laravel
   - Logga risultato

## 📊 Monitoring e Logging

### Log Files
- `storage/logs/zapier.log` - Log dedicati Zapier
- `storage/logs/laravel.log` - Log generali

### Database Logs
```sql
SELECT * FROM zapier_logs 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY created_at DESC;
```

### Statistiche
```bash
# Via comando
php artisan zapier:test --webhook=status

# Via API
curl -X GET http://localhost:8000/api/zapier/stats
```

## 🛠️ Troubleshooting

### Problemi Comuni

1. **Webhook non ricevuti**
   - Verifica ZAPIER_ENABLED=true
   - Controlla URL webhook in Zapier
   - Verifica token di validazione

2. **Eventi non triggerrati**
   - Controlla listener registrati
   - Verifica queue worker attivo
   - Controlla log per errori

3. **Rate limiting**
   - Ajusta `ZAPIER_RATE_LIMIT_REQUESTS`
   - Verifica IP whitelist

### Debug Commands

```bash
# Verifica configurazione
php artisan zapier:test --webhook=config

# Test connettività
php artisan zapier:test --webhook=patient --url=https://webhook.site/unique-id

# Controlla log
tail -f storage/logs/zapier.log

# Controlla queue
php artisan queue:failed
```

## 🔐 Sicurezza

### Configurazioni Consigliate

```env
ZAPIER_VALIDATE_SIGNATURES=true
ZAPIER_RATE_LIMIT_ENABLED=true
ZAPIER_RATE_LIMIT_REQUESTS=100
ZAPIER_RATE_LIMIT_WINDOW=60
```

### Headers di Sicurezza
- `X-Zapier-Token` - Token di validazione
- `X-Zapier-Signature` - Firma webhook (se abilitata)
- Rate limiting per IP

## 📈 Performance

### Raccomandazioni
- Usa queue per webhook outgoing (`ZAPIER_QUEUE_ENABLED=true`)
- Imposta timeout appropriati (`ZAPIER_TIMEOUT=30`)
- Configura retry automatici (`ZAPIER_RETRY_ATTEMPTS=3`)
- Cleanup log periodico (`ZAPIER_LOG_CLEANUP_DAYS=30`)

### Monitoring Metriche
- Success rate webhook
- Tempo di risposta medio  
- Numero di retry
- Log di errori

## 🎯 Utilizzo nel Progetto Clinica

### Eventi Supportati
- **PatientCreated** - Nuovo paziente registrato
- **PatientUpdated** - Dati paziente modificati
- **AppointmentScheduled** - Appuntamento prenotato
- **AppointmentConfirmed** - Appuntamento confermato
- **ConsentFormSent** - Modulo consenso inviato

### Esempi Pratici

```php
// Nei controller pazienti
class PatientController extends Controller 
{
    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());
        
        // Trigger evento Zapier
        event(new PatientCreated($patient));
        
        return response()->json($patient);
    }
}
```

## 🚀 Deploy in Produzione

### Checklist Pre-Deploy
- [ ] Configurare webhook URLs reali in Zapier
- [ ] Impostare token di sicurezza sicuri
- [ ] Configurare queue worker
- [ ] Testare connettività
- [ ] Verificare rate limiting
- [ ] Setup monitoring

### Environment Produzione
```env
ZAPIER_ENABLED=true
ZAPIER_VALIDATION_TOKEN=secure-production-token
ZAPIER_LOG_LEVEL=warning
ZAPIER_QUEUE_ENABLED=true
ZAPIER_RATE_LIMIT_ENABLED=true
ZAPIER_VALIDATE_SIGNATURES=true
```

---

## 📞 Supporto

Per problemi o domande sull'integrazione Zapier:
1. Controlla i log: `storage/logs/zapier.log`
2. Esegui diagnostici: `php artisan zapier:test`
3. Verifica configurazione webhook in Zapier
4. Controlla connettività di rete

L'integrazione è progettata per essere robusta, scalabile e facilmente estendibile per future necessità della clinica dentale.
