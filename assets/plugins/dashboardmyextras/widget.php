<?php
/**
 * DashboardMyExtras — widget della dashboard: extras con aggiornamenti disponibili.
 * Richiede il modulo MyExtras 1.7.1 o successivo (interfaccia dati: MyExtras::findModule() e dashboardData(), api 1).
 * Evento OnManagerWelcomeHome, Evo 1.4, 3.1 e 3.5.
 *
 * Il modulo dà solo i dati, letti dal catalogo in cache. La tabella la costruisce js/widget.js, che aggiorna anche il
 * catalogo in secondo piano se è vecchio: la dashboard non aspetta mai GitHub.
 */
if (!defined('IN_MANAGER_MODE') || IN_MANAGER_MODE !== true) {
    die('<b>INCLUDE_ORDERING_ERROR</b><br /><br />Please use the EVO Content Manager instead of accessing this file directly.');
}

define('DASHBOARDMYEXTRAS_REQUIRES', '1.7.1');

/**
 * @param array $widgets widget ricevuti dall'evento
 * @param array $p       parametri del plugin
 * @return string widget serializzati, '' = nessuna modifica alla dashboard
 */
function dashboardmyextras_widget($modx, array $widgets, array $p)
{
    if (!dashboardmyextras_allowed($p) || !$modx->hasPermission('exec_module')) {
        return '';
    }
    $h = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };

    // la versione si legge dal file prima di includerlo: core.php delle versioni < 1.7.0 aprirebbe il modulo qui
    $core = MODX_BASE_PATH . 'assets/modules/myextras/core.php';
    $version = is_file($core) && preg_match("/'MYX_VERSION',\s*'([^']+)'/", (string)file_get_contents($core), $m) ? $m[1] : '';
    $ok = $version !== '' && version_compare($version, DASHBOARDMYEXTRAS_REQUIRES, '>=');
    if ($ok) {
        defined('MYX_WIDGET') || define('MYX_WIDGET', true);
        require_once $core;
        $ok = method_exists('MyExtras', 'dashboardData') && method_exists('MyExtras', 'findModule') && MyExtras::DASHBOARD_API === 1;
    }
    if (!$ok) {
        // avviso solo a chi può rimediare
        return $modx->hasPermission('edit_plugin') ? dashboardmyextras_output($modx, $widgets, $p, 'MyExtras', '<div class="card-block"><p>DashboardMyExtras requires <a href="https://github.com/Nicola1971/MyExtras" target="_blank" rel="noopener">MyExtras</a> '
            . DASHBOARDMYEXTRAS_REQUIRES . ' or later' . ($version !== '' ? ' (installed: ' . $h($version) . ')' : '') . '.</p></div>') : '';
    }

    $mod = MyExtras::findModule($modx);
    if (!$mod) {
        return '';
    }
    $params = $modx->parseProperties($mod['properties'], $mod['guid'], 'module');
    $myx = new MyExtras($modx, is_array($params) ? $params : array());
    $data = $myx->dashboardData();
    if ($data === null) {
        return '';
    }

    $hours = isset($p['wdg_hours']) && $p['wdg_hours'] !== '' ? max(0, (int)$p['wdg_hours']) : 12;
    $check = $hours > 0 && $data['can_check'] && time() - $data['updated'] >= $hours * 3600;
    $showEmpty = isset($p['wdg_empty']) && $p['wdg_empty'] === 'yes';
    $visible = $data['updates'] || ($showEmpty && $data['updated']);
    if (!$visible && !$check) {
        return '';
    }

    $moduleUrl = $myx->moduleUrl($mod['id']);
    $json = json_encode(array(
        'data'  => $data,
        'empty' => $showEmpty,
        'check' => $check ? $moduleUrl . '&action=widget' : '',
        'text'  => array(
            'type'      => $myx->text('widget_type'),
            'installed' => $myx->text('installed_version'),
            'version'   => $myx->text('widget_new_version'),
            'date'      => $myx->text('date'),
            'none'      => $myx->text('widget_none'),
        ),
    ));
    // la dashboard passa dal parser di Evo: con le entità un titolo con [[...]] o {{...}} resta testo
    $json = str_replace(array('[', ']', '{', '}'), array('&#91;', '&#93;', '&#123;', '&#125;'), $h($json));

    $body = '<div class="dme-list" data-widget="' . $json . '"></div>'
        . '<div class="dme-foot"><a class="btn btn-sm btn-primary" target="main" href="' . $h($moduleUrl) . '&amp;myx_cat=updates">'
        . $h($myx->text('widget_open')) . '</a> <small class="dme-when"></small>'
        . ($check ? ' <small class="dme-busy">' . $h($myx->text('updating_catalog')) . '</small>' : '') . '</div>'
        . '<script src="' . $h(dashboardmyextras_asset($modx, 'js/widget.js')) . '"></script>';
    return dashboardmyextras_output($modx, $widgets, $p, 'MyExtras: ' . $h($myx->text('updates_available'))
        . ' (<span class="dme-count">' . count($data['updates']) . '</span>)', $body, (bool)$visible);
}

/** Aggiunge il widget a quelli della dashboard */
function dashboardmyextras_output($modx, array $widgets, array $p, $title, $body, $visible = true)
{
    $width = isset($p['wdg_width']) && in_array((int)$p['wdg_width'], array(3, 4, 6, 12), true) ? (int)$p['wdg_width'] : 6;
    // Evo 3.5 ha icone proprie (tabler), prima Font Awesome
    $tabler = isset($widgets['welcome']['icon']) && strpos($widgets['welcome']['icon'], 'tabler-') === 0;
    $own = array('dashboardmyextras' => array(
        'menuindex' => (string)(isset($p['wdg_order']) ? (int)$p['wdg_order'] : 0),
        'id'        => 'dashboardmyextras',
        'cols'      => 'col-sm-' . $width . ($visible ? '' : ' dme-hidden'),
        'icon'      => $tabler ? 'tabler-package' : 'fa-cloud-download',
        'title'     => $title . dashboardmyextras_config_button($modx),
        'body'      => '<link rel="stylesheet" href="' . htmlspecialchars(dashboardmyextras_asset($modx, 'css/widget.css'), ENT_QUOTES, 'UTF-8') . '">' . $body,
        'hide'      => '0',
    ));

    // Evo unisce i risultati dei plugin e vince l'ultimo: ripetere qui i widget originali annullerebbe le scelte di
    // WidgetManager, se è già stato eseguito. In quel caso basta il proprio, perché gli altri li ha già restituiti lui.
    $plugins = isset($modx->pluginEvent['OnManagerWelcomeHome']) ? (array)$modx->pluginEvent['OnManagerWelcomeHome'] : array();
    $before = array_slice($plugins, 0, (int)array_search($modx->event->activePlugin, $plugins, true));
    return serialize(in_array('WidgetManager', $before, true) ? $own : array_merge($widgets, $own));
}

/** URL di un file del widget, con la data di modifica: dopo un aggiornamento il browser lo riprende da solo */
function dashboardmyextras_asset($modx, $file)
{
    return $modx->config['site_url'] . 'assets/plugins/dashboardmyextras/' . $file . '?v=' . (int)@filemtime(__DIR__ . '/' . $file);
}

/** Restrizioni di visualizzazione: stessi parametri e valori degli altri widget della dashboard */
function dashboardmyextras_allowed(array $p)
{
    $role = isset($_SESSION['mgrRole']) ? (int)$_SESSION['mgrRole'] : 0;
    $user = isset($_SESSION['mgrShortname']) ? (string)$_SESSION['mgrShortname'] : '';
    switch (isset($p['wdgVisibility']) ? $p['wdgVisibility'] : 'AdminOnly') {
        case 'All':
            return true;
        case 'AdminExcluded':
            return $role !== 1;
        case 'ThisRoleOnly':
            return isset($p['ThisRole']) && trim($p['ThisRole']) !== '' && $role === (int)$p['ThisRole'];
        case 'ThisUserOnly':
            return isset($p['ThisUser']) && $user !== '' && strcasecmp($user, trim($p['ThisUser'])) === 0;
        default:
            return $role === 1; // AdminOnly
    }
}

/** Icona nel titolo: apre la configurazione del plugin, per chi può modificarlo (come OutdatedExtrasCheck) */
function dashboardmyextras_config_button($modx)
{
    if (!$modx->hasPermission('edit_plugin')) {
        return '';
    }
    global $_lang;
    $name = $modx->db->escape($modx->event->activePlugin);
    $id = (int)$modx->db->getValue($modx->db->select('id', $modx->getFullTableName('site_plugins'), "name='{$name}' AND disabled=0", 'id DESC', 1));
    if (!$id) {
        return '';
    }
    $title = isset($_lang['settings_config']) ? $_lang['settings_config'] : 'Configuration';
    $popup = array('url' => MODX_MANAGER_URL . '?a=102&id=' . $id . '&tab=1', 'title1' => $title, 'icon' => 'fa-cog',
        'iframe' => 'iframe', 'selector2' => '#tabConfig', 'position' => 'center', 'width' => '80%', 'height' => '80%',
        'hide' => 0, 'hover' => 0, 'overlay' => 1, 'overlayclose' => 1);
    // il manager ricorda l'ultima scheda in un cookie: 1 = Configurazione (vale con "Ricorda l'ultima scheda" attivo)
    return ' <a href="javascript:;" class="text-muted pull-right float-right dme-cog" data-toggle="tooltip" title="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '" onclick="document.cookie=\'webfxtab_pluginPane=1; path=/\';parent.modx.popup(' . htmlspecialchars(json_encode($popup), ENT_QUOTES, 'UTF-8') . ')"><i class="fa fa-cog fa-spin-hover"></i></a>';
}
