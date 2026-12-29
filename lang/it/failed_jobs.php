<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'connection' => ['label' => 'Connessione'],
        'queue' => ['label' => 'Coda'],
        'failed_at' => ['label' => 'Fallito'],
        'uuid' => ['label' => 'UUID'],
        'payload' => ['label' => 'Payload'],
        'exception' => ['label' => 'Eccezione'],
        'job' => ['label' => 'Cosa non è riuscito'],
        'error' => ['label' => 'Motivo e cosa fare'],
        'exception_class' => ['label' => 'Tipo'],
    ],
    'actions' => [
        'retry' => [
            'label' => 'Riprova',
            'tooltip' => 'Rimetti in coda questo job',
            'confirm' => 'Il job torna in coda e viene rieseguito. Ha senso solo se la causa è stata corretta.',
            'done' => 'Job rimesso in coda',
        ],
        'retry_all' => [
            'label' => 'Riprova tutti',
            'confirm' => 'Tutti i job falliti tornano in coda. Ha senso solo se le cause sono state corrette.',
            'done' => 'Tutti i job falliti sono stati rimessi in coda',
        ],
        'delete_all' => [
            'label' => 'Elimina tutti',
            'confirm' => 'Tutti i lavori falliti vanno persi, anche quelli nascosti dai filtri: i messaggi non ancora partiti non partiranno più da qui.',
            'done' => 'Job falliti eliminati',
        ],
        'retry_selected' => [
            'label' => 'Riprova selezionati',
            'confirm' => 'I job selezionati tornano in coda. Ha senso solo se la causa è stata corretta.',
            'done' => 'Job selezionati rimessi in coda',
        ],
        'delete_selected' => [
            'label' => 'Elimina selezionati',
            'confirm' => 'Quello che elimini va perso: un messaggio non ancora partito non partirà più da qui.',
            'done' => 'Job selezionati eliminati',
        ],
        'count' => 'Job interessati: :count',
        'nothing_done' => 'Nessun job da elaborare: forse sono già stati ritentati o eliminati',
        'view' => ['label' => 'Dettaglio'],
        'edit' => ['label' => 'Modifica'],
        'delete' => ['label' => 'Elimina'],
    ],
    'hints' => [
        'data_truncated' => 'Il valore non entra nella colonna: tipo o lunghezza della colonna non adatti (es. ID UUID in una colonna numerica). Correggi lo schema, poi riprova.',
        'duplicate_entry' => 'Esiste già un record con la stessa chiave unica: il job è stato eseguito due volte o il dato è duplicato.',
        'unknown_column' => 'Colonna inesistente: manca una migrazione o il codice usa un nome vecchio.',
        'missing_table' => 'Tabella inesistente: manca una migrazione o la connessione punta al database sbagliato.',
        'connection_refused' => 'Database o servizio non raggiungibile al momento dell\'esecuzione: se ora risponde, riprova.',
        'model_not_found' => 'Il record su cui lavorava il job non esiste più (cancellato prima dell\'esecuzione): riprovare non serve, elimina il job.',
        'mail_server_refused' => 'Il server di posta non ha accettato il messaggio o non risponde: controlla la configurazione della posta, poi riprova.',
        'timeout' => 'Il job ha superato il tempo o i tentativi: va reso più leggero o va alzato il timeout del worker.',
    ],
    'table' => [
        'empty_heading' => 'Nessun job fallito',
        'empty_description' => 'Non ci sono job falliti da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'queue' => [
            'label' => 'Coda',
        ],
        'connection' => [
            'label' => 'Connessione',
        ],
        'job_type' => [
            'label' => 'Tipo di job',
        ],
        'failed_at' => [
            'label' => 'Data del fallimento',
            'from' => 'Falliti dal',
            'until' => 'Falliti fino al',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-exclamation-triangle',
    ],
];
