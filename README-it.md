# DashboardMyExtras

[English](README.md) | **Italiano**

**Widget per la dashboard di Evolution CMS 1.4.x e 3.x che elenca gli extras da aggiornare**

> **Richiede il modulo [MyExtras](https://github.com/Nicola1971/MyExtras), versione 1.7.1 o successiva.**

Il widget mostra nella dashboard del manager gli extras con aggiornamenti disponibili trovati da MyExtras: nome, tipo,
versione installata e nuova, data della release, con le più recenti in cima. **Apri MyExtras** apre il modulo sulla
categoria *Aggiornamenti disponibili*. Se è tutto aggiornato, il widget non compare.

La dashboard non aspetta mai GitHub: il widget legge il catalogo salvato in cache da MyExtras e, se ha più di 12 ore,
il browser lo aggiorna in secondo piano. Se in MyExtras *Catalog refresh on open* è su `manual`, non lo fa mai.

## Installazione

1. Installa MyExtras 1.7.1 o successivo.
2. Installa DashboardMyExtras da MyExtras, come qualsiasi altro extra, oppure carica lo ZIP da *Installa da file*.
3. Attiva il plugin **DashboardMyExtras** in Elementi > Plugin: di default è **disattivato**.

Se hai usato MyExtras 1.7.0, che comprendeva il widget, puoi eliminare il vecchio plugin **MyExtrasWidget**.

## Configurazione

L'icona dell'ingranaggio nel titolo del widget apre la configurazione del plugin.

| Parametro (scheda Configurazione) | Default | Descrizione |
|---|---|---|
| Show widget for | AdminOnly | `All` tutti, `AdminOnly` solo amministratori, `AdminExcluded` tutti tranne gli amministratori, `ThisRoleOnly` un ruolo, `ThisUserOnly` un utente |
| Run only for this role (role id) | | Con `ThisRoleOnly`: l'id del ruolo |
| Run only for this user (username) | | Con `ThisUserOnly`: il nome utente del manager |
| Widget width (columns) | 6 | `12` larghezza intera, `6` metà, `4` un terzo, `3` un quarto |
| Widget sort order (menuindex) | 0 | Posizione tra i widget della dashboard: il numero più basso viene prima |
| Show the widget when there are no updates | no | `yes` = sempre visibile, con "Tutti gli extras sono aggiornati" |
| Check for updates from the dashboard every N hours (0: never) | 12 | Età minima del catalogo prima che la dashboard lo aggiorni. `0` = il catalogo si aggiorna solo dal modulo |

Qualunque sia il valore di *Show widget for*, il widget lo vede solo chi può eseguire il modulo MyExtras e aggiornare
gli extras (*Users who can install and uninstall* in MyExtras).

## Lingue

I testi sono quelli di MyExtras: italiano, inglese, tedesco, spagnolo, francese, olandese, russo e ucraino.
