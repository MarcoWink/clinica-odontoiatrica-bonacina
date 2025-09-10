# Laravel Zapier Integration Service - Development Guide

## Panoramica del Progetto

Sviluppo di un servizio astratto per gestire comunicazioni bidirezionali tra Laravel e Zapier, con focus su scalabilità e riutilizzabilità per il progetto clinica dentale.

## Architettura del Sistema

### Componenti Principali

1. **ZapierService** - Servizio principale per gestione comunicazioni
2. **ZapierWebhookController** - Controller per ricevere webhook da Zapier
3. **ZapierEventDispatcher** - Sistema eventi per trigger verso Zapier
4. **ZapierTestController** - Controller per test e debug
5. **ZapierConfiguration** - Gestione configurazioni e mapping

## Struttura File da Creare

```
app/
├── Services/
│   ├── Zapier/
│   │   ├── ZapierService.php
│   │   ├── ZapierEventDispatcher.php
│   │   ├── ZapierWebhookValidator.php
│   │   └── ZapierConfigurationManager.php
│   └── Integration/
│       └── AbstractIntegrationService.php
├── Http/Controllers/Api/
│   ├── ZapierWebhookController.php
│   └── ZapierTestController.php
├── Events/Zapier/
│   ├── ZapierEventReceived.php
│   └── ZapierEventSent.php
├── Listeners/Zapier/
│   ├── ProcessIncomingZapierEvent.php
│   └── LogZapierActivity.php
└── Models/
    └── ZapierLog.php
```

## 1. Servizio Base Astratto (AbstractIntegrationService)

### Responsabilità
- Fornire interfaccia comune per tutti i servizi di integrazione
- Gestire autenticazione e validazione base
- Logging standardizzato delle attività
- Gestione errori e retry logic

### Metodi da Implementare
- `authenticate()` - Gestione autenticazione
- `validatePayload($data)` - Validazione dati in ingresso
- `processIncoming($data)` - Elaborazione dati ricevuti
- `sendOutgoing($event, $data)` - Invio dati verso servizio esterno
- `log($action, $data, $status)` - Logging attività

## 2. ZapierService (Estende AbstractIntegrationService)

### Configurazione
- Gestire URL webhook dinamici per ambienti diversi
- Mapping eventi Laravel → Zapier hooks
- Token di autenticazione e validazione
- Configurazione retry e timeout

### Funzionalità Outbound (Laravel → Zapier)
- Mappare eventi Laravel a webhook Zapier specifici
- Trasformare dati model Laravel in formato Zapier
- Gestire code per invii asincroni
- Retry automatico in caso di fallimento

### Funzionalità Inbound (Zapier → Laravel)
- Validare webhook autentici da Zapier
- Mappare dati Zapier a eventi/azioni Laravel
- Trigger processi interni basati su eventi Zapier
- Gestire duplicati e idempotenza

## 3. ZapierWebhookController

### Endpoint Principali

#### POST /api/zapier/webhook
- Ricevere tutti i webhook da Zapier
- Validare autenticità richiesta
- Dispatch eventi appropriati
- Rispondere con status appropriato

#### POST /api/zapier/webhook/{type}
- Endpoint specifici per tipologie di eventi
- Validazione payload specifico per tipo
- Routing diretto a handler appropriato

### Gestione Errori
- Validazione payload con response code appropriati
- Logging errori per debug
- Response standardizzate per Zapier
- Gestione timeout e payload troppo grandi

## 4. Sistema Eventi Laravel

### Eventi da Creare

#### Per il Progetto Clinica
- `PatientCreated` - Nuovo paziente creato
- `AppointmentScheduled` - Appuntamento prenotato
- `AppointmentConfirmed` - Appuntamento confermato
- `ConsentFormSent` - Consenso inviato
- `ReminderSent` - Reminder inviato

### Listener
- `SendToZapier` - Invia evento a Zapier quando rilevante
- `LogZapierActivity` - Log tutte le attività Zapier
- `ProcessZapierWebhook` - Processa webhook ricevuti

## 5. ZapierTestController

### Endpoint di Test

#### GET /api/zapier/test/send-appointment
- Simula creazione appuntamento
- Invia dati di test a Zapier
- Mostra response e timing

#### GET /api/zapier/test/send-patient
- Simula creazione paziente
- Test payload complesso
- Verifica mapping dati

#### POST /api/zapier/test/receive
- Simula ricezione webhook
- Test validazione e processing
- Debug response del sistema

#### GET /api/zapier/test/status
- Status connessioni Zapier
- Ultimi eventi inviati/ricevuti
- Health check generale

## 6. Configurazione e Mapping

### File Config zapier.php
```php
// Struttura configurazione da creare
'webhooks' => [
    'appointment_created' => env('ZAPIER_APPOINTMENT_WEBHOOK'),
    'patient_created' => env('ZAPIER_PATIENT_WEBHOOK'),
    // ...
],
'validation' => [
    'token' => env('ZAPIER_VALIDATION_TOKEN'),
    'required_headers' => ['X-Zapier-Token'],
],
'mapping' => [
    // Mapping eventi Laravel → Zapier
]
```

### Mapping Dati
- Trasformare modelli Laravel in formato Zapier-friendly
- Gestire campi required vs optional
- Normalizzare date e formati
- Gestire relazioni e dati annidati

## 7. Database e Logging

### Tabella zapier_logs
- `id`, `event_type`, `direction` (in/out)
- `payload`, `response`, `status`
- `webhook_url`, `retries`, `timestamps`

### Logging Strategy
- Log tutti gli eventi in/out
- Separare log di debug da quelli di produzione
- Retention policy per log vecchi
- Dashboard per monitoraggio attività

## 8. Testing e Debug

### Test Automatizzati
- Unit test per ZapierService
- Test HTTP per controller webhook
- Test integrazione con mock Zapier
- Test mapping e trasformazioni dati

### Tool di Debug
- Dashboard web per visualizzare log
- Comando Artisan per test connettività
- Replay di webhook per debug
- Monitoring performance e errori

## 9. Sicurezza e Validazione

### Validazione Webhook
- Verifica token Zapier negli header
- Validazione payload structure
- Rate limiting per prevenire abuse
- IP whitelisting se necessario

### Gestione Dati Sensibili
- Non loggare dati medici sensibili
- Crittografia per dati a riposo nei log
- Purging automatico log vecchi
- Compliance GDPR per dati pazienti

## 10. Deployment e Configurazione

### Environment Variables
```env
ZAPIER_ENABLED=true
ZAPIER_BASE_WEBHOOK_URL=https://hooks.zapier.com/hooks/catch/
ZAPIER_VALIDATION_TOKEN=your-secret-token
ZAPIER_LOG_LEVEL=info
ZAPIER_RETRY_ATTEMPTS=3
```

### Queue Configuration
- Configurare queue per invii asincroni
- Worker dedicati per processare eventi Zapier
- Gestione fallimenti e retry

## 11. Flusso di Sviluppo

### Fase 1 - Struttura Base
1. Creare AbstractIntegrationService
2. Implementare ZapierService base
3. Creare controller webhook principale
4. Setup logging e configurazione

### Fase 2 - Eventi e Mapping
1. Definire eventi per clinica dentale
2. Creare mapping dati
3. Implementare listener
4. Test basic send/receive

### Fase 3 - Test e Debug
1. Creare ZapierTestController
2. Implementare tool di debug
3. Test con Zapier reale
4. Ottimizzare performance

### Fase 4 - Produzione
1. Security hardening
2. Monitoring e alerting
3. Documentation per team
4. Deploy in staging/production

## 12. Utilizzi Futuri

### Estensibilità
- Pattern adapter per altre piattaforme (Make.com, etc.)
- Plugin system per custom transformations
- Template system per mapping rapidi
- Multi-tenant support

### Altri Casi d'Uso
- Integrazione CRM
- Sistemi di pagamento
- Email marketing
- Gestione documenti

## Note di Implementazione

### Best Practices
- Usare Design Pattern appropriati (Strategy, Observer)
- Separare concerns (validation, processing, sending)
- Implementare circuit breaker per fallimenti
- Usare cache per mapping frequenti

### Performance
- Queue async per operazioni lente
- Batch processing per eventi multipli
- Connection pooling per HTTP requests
- Monitoring memory usage

### Maintenance
- Automated tests comprehensive
- Documentation aggiornata
- Logging strutturato per debug
- Health checks per monitoring

## Deliverable Finali

1. **Servizio completo e testato**
2. **Controller di test funzionanti**
3. **Configurazione per ambiente sviluppo**
4. **Test automatizzati**
5. **Documentation tecnica**
6. **Dashboard di monitoring base**

Questo servizio fornirà una base solida per tutte le future integrazioni webhook del progetto clinica dentale e potrà essere riutilizzato per altri progetti simili.