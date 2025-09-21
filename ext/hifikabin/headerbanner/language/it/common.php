<?php
/**
*
* @package phpBB Extension - Header Banner
*
* @copyright (c) 2015 HiFiKabin
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

if (!defined('IN_PHPBB'))
{
        exit;
}
if (empty($lang) || !is_array($lang))
{
        $lang = array();
}

$lang = array_merge($lang, array(
        'ACP_HEADERBANNER_CONFIG_EXPLAIN'                               => 'Questa è la pagina di configurazione dell’estensione Header Banner',
        'ACP_HEADERBANNER_CONFIG_SET'                                   => 'Configurazione',

        'HEADERBANNER_CONFIG'                                                   => 'Impostazioni Header Banner',
        'HEADERBANNER_SAVED'                                                    => 'Impostazioni Header Banner salvate',

        'HEADERBANNER'                                                                  => 'URL banner intestazione a larghezza piena',
        'HEADERBANNER_EXPLAIN'                                                  => 'Questo banner viene mostrato sui dispositivi desktop.',
        'HEADERBANNER_RESPONSIVE'                                               => 'URL banner intestazione per dispositivi mobili',
        'HEADERBANNER_RESPONSIVE_EXPLAIN'                               => 'Questo banner viene mostrato sui dispositivi portatili.',
        'HEADERBANNER_PLACEHOLDER'                                              => 'http://mysite.com/images/banner.jpg',
        'HEADERBANNER_SELECT'                                                   => 'Vuoi attivare l’estensione Header Banner?',

        'HEADERBANNER_DESTINATION'                                              => 'Vuoi che il banner punti a una destinazione alternativa?',
        'HEADERBANNER_DESTINATION_NAME'                                 => 'Nome del sito alternativo verso cui punta il banner',
        'HEADERBANNER_URL'                                                              => 'Destinazione alternativa',
        'HEADERBANNER_OPEN'                                                             => 'Vuoi aprire il link sopra in una nuova scheda/finestra?',
        'HEADERBANNER_URL_EXPLAIN'                                              => 'Inserisci l’URL COMPLETO della destinazione alternativa cliccando il banner',
        'HEADERBANNER_URL_PLACEHOLDER'                                  => 'https://altrosito.com',

        'HEADERBANNER_LOGO'                                                             => 'Vuoi posizionare il logo del sito sopra il banner?',

        'HEADERBANNER_MOBILE'                                                   => 'Vuoi usare un banner alternativo per gli schermi piccoli?',

        'HEADERBANNER_CORNER'                                                   => 'Raggio degli angoli',
        'HEADERBANNER_CORNER_EXPLAIN'                                   => 'Vuoi arrotondare gli angoli dell’immagine sopra?',
        'HEADERBANNER_PX'                                                               => 'px',

        'HEADERBANNER_BACKGROUND'                                               => 'Vuoi nascondere il colore di sfondo dell’intestazione?',

        'HEADERBANNER_SIZE'                                                             => 'Larghezza banner desktop',
        'HEADERBANNER_RESPONSIVE_SIZE'                                  => 'Larghezza banner dispositivi mobili',
        'HEADERBANNER_SIZE_EXPLAIN'                                             => 'Il banner verrà mostrato alla larghezza dell’intestazione del forum o del banner stesso (quella minore). Se vuoi impostare una larghezza massima puoi farlo qui. Valore predefinito 1500px.',
        'HEADERBANNER_RESPONSIVE_SIZE_EXPLAIN'                  => 'Il banner verrà mostrato alla larghezza dell’intestazione del forum o del banner stesso (quella minore). Se vuoi impostare una larghezza massima puoi farlo qui. Valore predefinito 700px.',
        'HEADERBANNER_REQUIRED'                                                 => 'Obbligatorio',

        'HEADERBANNER_SEARCH'                                                   => 'Dove desideri mostrare la ricerca?',
        'HEADERBANNER_SEARCH_HEADER_TOP_LEFT'                   => 'Intestazione in alto a sinistra',
        'HEADERBANNER_SEARCH_HEADER_TOP_RIGHT'                  => 'Intestazione in alto a destra',
        'HEADERBANNER_SEARCH_HEADER_BOTTOM_LEFT'                => 'Intestazione in basso a sinistra',
        'HEADERBANNER_SEARCH_HEADER_BOTTOM_RIGHT'               => 'Intestazione in basso a destra',
        'HEADERBANNER_SEARCH_HEADER_BOTTOM_MIDDLE'              => 'Intestazione in basso al centro',
        'HEADERBANNER_SEARCH_NAVBAR'                                    => 'Barra di navigazione',
        'HEADERBANNER_SEARCH_REMOVE'                                    => 'In nessun punto',

        'HEADERBANNER_DESKTOP_FILE'                                     => 'Seleziona banner desktop',
        'HEADERBANNER_DESKTOP_FILE_EXPLAIN'                     => 'Scegli un’immagine già presente sul server o caricane una nuova per gli schermi grandi.',
        'HEADERBANNER_MOBILE_FILE'                                      => 'Seleziona banner mobile',
        'HEADERBANNER_MOBILE_FILE_EXPLAIN'                      => 'Scegli un’immagine già presente sul server o caricane una nuova per i dispositivi mobili.',
        'HEADERBANNER_FILE_NONE'                                        => 'Usa solo l’URL remoto',
        'HEADERBANNER_PREVIEW'                                          => 'Anteprima',
        'HEADERBANNER_UPLOAD_DESKTOP'                           => 'Carica banner desktop',
        'HEADERBANNER_UPLOAD_MOBILE'                            => 'Carica banner mobile',
        'HEADERBANNER_UPLOAD_HELP_DESKTOP'                      => 'Suggerimento: usa un’immagine panoramica (ad es. 1200×300px). Formati consentiti: %1$s. Dimensione massima: %2$s MB.',
        'HEADERBANNER_UPLOAD_HELP_MOBILE'                       => 'Suggerimento: usa un’immagine ottimizzata per il mobile (ad es. 600×300px). Formati consentiti: %1$s. Dimensione massima: %2$s MB.',
        'HEADERBANNER_UPLOAD_NO_FILE'                           => 'Seleziona un file da caricare.',
        'HEADERBANNER_UPLOAD_INVALID_MIME'                      => 'Il file caricato ha un MIME non valido (%s).',
        'HEADERBANNER_UPLOAD_SUCCESS_DESKTOP'           => 'Banner desktop caricato correttamente: %s',
        'HEADERBANNER_UPLOAD_SUCCESS_MOBILE'            => 'Banner mobile caricato correttamente: %s',
        'HEADERBANNER_DELETE_DESKTOP'                   => 'Elimina banner desktop',
        'HEADERBANNER_DELETE_MOBILE'                    => 'Elimina banner mobile',
        'HEADERBANNER_DELETE_CONFIRM_DESKTOP'           => 'Sei sicuro di voler eliminare il banner desktop “%s”?',
        'HEADERBANNER_DELETE_CONFIRM_MOBILE'            => 'Sei sicuro di voler eliminare il banner mobile “%s”?',
        'HEADERBANNER_DELETE_SUCCESS_DESKTOP'           => 'Banner desktop eliminato correttamente: %s',
        'HEADERBANNER_DELETE_SUCCESS_MOBILE'            => 'Banner mobile eliminato correttamente: %s',
        'HEADERBANNER_DELETE_NO_SELECTION'              => 'Seleziona un banner da cancellare.',
        'HEADERBANNER_DELETE_FILE_NOT_FOUND'            => 'Impossibile trovare il file banner selezionato: %s',
        'HEADERBANNER_DELETE_ERROR'                     => 'Impossibile eliminare il banner selezionato.',
        'HEADERBANNER_CANNOT_CREATE_DIRECTORY'          => 'Impossibile creare la cartella dei banner (%s). Controlla i permessi.',
        'HEADERBANNER_UPLOAD_GENERAL_ERROR'             => 'Impossibile caricare il banner. Riprova.',

        'HEADERBANNER_UPLOAD_PHP_SIZE_NA'                       => 'Il file caricato supera la dimensione massima configurata dal server.',
        'HEADERBANNER_UPLOAD_PHP_SIZE_OVERRUN'          => 'Il file caricato è troppo grande. Dimensione massima consentita: %1$s %2$s.',
        'HEADERBANNER_UPLOAD_WRONG_FILESIZE'            => 'Il file caricato è troppo grande. Dimensione massima consentita: %1$d %2$s.',
        'HEADERBANNER_UPLOAD_PARTIAL_UPLOAD'            => 'Il file è stato caricato solo parzialmente.',
        'HEADERBANNER_UPLOAD_NOT_UPLOADED'              => 'Nessun file è stato caricato.',
        'HEADERBANNER_UPLOAD_NO_TEMP_DIR'               => 'Cartella temporanea di upload mancante.',
        'HEADERBANNER_UPLOAD_PHP_UPLOAD_STOPPED'        => 'Un’estensione PHP ha interrotto il caricamento del file.',
        'HEADERBANNER_UPLOAD_GENERAL_UPLOAD_ERROR'      => 'Impossibile spostare il file caricato nella destinazione.',
        'HEADERBANNER_UPLOAD_EMPTY_FILEUPLOAD'          => 'Il file caricato è vuoto.',
        'HEADERBANNER_UPLOAD_INVALID_FILENAME'          => 'Il nome file “%s” non è consentito.',
        'HEADERBANNER_UPLOAD_DISALLOWED_EXTENSION'      => 'L’estensione “%s” non è consentita.',
        'HEADERBANNER_UPLOAD_DISALLOWED_CONTENT'        => 'Il file caricato contiene contenuto non consentito.',
));
