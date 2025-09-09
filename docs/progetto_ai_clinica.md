# PROGETTO DI LAVORO N°1 – Descrizione dei Servizi e Fasi di Rilascio

Il presente documento descrive nel dettaglio le funzionalità e le attività da realizzare nell'ambito del progetto di sviluppo e implementazione dell'agente di Intelligenza Artificiale per clinica dentale.

## Primo Rilascio - 01.10.2025

Il primo rilascio introduce tutte le funzioni di base per la comunicazione con il paziente: invio automatico dei consensi informati, spiegazioni sulla prima visita, gestione delle prenotazioni per prime visite e igiene, conferme via WhatsApp e reminder automatici. In pratica, riduce al minimo il lavoro manuale della segreteria e garantisce che il paziente arrivi sempre preparato, informato e puntuale.

### Funzionalità incluse:
- Invio automatico del consenso informato da firmare prima della visita
- Invio di un messaggio informativo sul funzionamento della prima visita
- Gestione e fissazione appuntamenti esclusivamente per:
  - Prime visite
  - Sedute di igiene
- Invio di conferme prenotazione tramite WhatsApp
- Invio di reminder automatici per la conferma della visita
- Invio del consenso informato per eventuali interventi chirurgici
- Reminder aggiuntivi per garantire che il consenso chirurgico venga portato firmato

## Secondo Rilascio - 01.01.2026

Il secondo rilascio arricchisce l'esperienza del paziente dopo la visita: l'agente AI invia presentazioni, foto cliniche e documenti utili (come radiografie o referti) in modo sicuro e veloce. Questo permette al paziente di comprendere meglio la propria situazione e rafforza la percezione di professionalità e trasparenza della clinica.

### Funzionalità incluse:
- Creazione e invio al paziente di una presentazione contenente le foto cliniche della prima visita
- Invio al paziente di documenti clinici (es. radiografie, referti, report), tramite:
  - Link esterni sicuri, oppure
  - Upload manuale protetto

## Terzo Rilascio - 01.04.2026

Il terzo rilascio si rivolge verso l'interno. Introduce un processo di onboarding strutturato per il nuovo personale: tramite video e procedure già pronte, l'agente AI rende immediato l'accesso alle informazioni chiave su protocolli clinici, flussi operativi e linee guida della clinica. In questo modo i nuovi collaboratori imparano più velocemente, si riducono gli errori iniziali e l'inserimento diventa più uniforme ed efficace.

### Funzionalità incluse:
- Creazione di un processo di onboarding digitale basato su:
  - Video (ove forniti dal Cliente)
  - Procedure e protocolli operativi della clinica
- Accesso immediato alle informazioni chiave relative a:
  - Protocolli clinici
  - Flussi operativi
  - Linee guida interne

## Quarto Rilascio - 01.07.2026

Il quarto rilascio ottimizza i processi interni tra clinica e laboratorio: le scansioni digitali vengono inviate via email o con upload semplificato, e la segreteria riceve una conferma immediata sotto forma di log o notifica. Questo garantisce tracciabilità, riduce il rischio di dimenticanze e rende più fluido il lavoro tra studio e laboratorio.

### Funzionalità incluse:
- Invio delle scansioni digitali al laboratorio (via email o upload semplificato)
- Notifica automatica o log di conferma alla segreteria dell'avvenuto invio

## Disposizioni Finali

- Le attività e le funzionalità descritte nel presente documento costituiscono l'oggetto specifico del servizio concordato tra le Parti
- Ogni ulteriore richiesta o sviluppo non espressamente indicato dovrà essere concordato separatamente e potrà comportare un adeguamento dei corrispettivi e dei tempi di esecuzione
- Eventuali materiali di proprietà del Cliente (es. video, documentazione interna, protocolli clinici) dovranno essere forniti in tempo utile, che non risponde di eventuali ritardi o mancate funzionalità dovuti all'assenza di tali contenuti
- La Società opererà in conformità alla normativa vigente, incluse le disposizioni in materia di protezione dei dati personali, nell'esecuzione dei servizi

## Stack Tecnologico Consigliato

- **Backend**: Laravel (PHP)
- **Frontend**: Vue.js
- **Database**: MySQL/PostgreSQL
- **Integrazioni**: WhatsApp Business API, Sistema di firma digitale
- **Storage**: Sicuro per documenti medici (GDPR compliant)
- **Deployment**: Server con certificazioni per dati sanitari

## Considerazioni per lo Sviluppo

### Sicurezza e Privacy
- Implementazione GDPR compliant
- Crittografia per documenti medici
- Sistema di autenticazione sicuro
- Log delle attività per audit

### Integrazioni Principali
- WhatsApp Business API per messaggi automatici
- Sistema di firma digitale per consensi
- Gestione sicura dei file medici
- Sistema di prenotazioni esistente (da definire)

### Architettura Modulare
- Sviluppo per rilasci incrementali
- API REST per comunicazione frontend-backend
- Sistema di code per processi asincroni
- Gestione eventi per automazioni