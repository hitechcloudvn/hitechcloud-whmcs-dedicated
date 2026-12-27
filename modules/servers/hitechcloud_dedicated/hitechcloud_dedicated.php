<?php

/**
 * HiTechCloud Dedicated / bare-metal servers and colocation — WHMCS provisioning module (hitechcloud_dedicated).
 *
 * Resells HiTechCloud Dedicated / bare-metal servers and colocation through the User API. Requires the core addon
 * (modules/addons/hitechcloud, repository hitechcloud-whmcs-core): it holds the API client,
 * the encrypted token, logging, product import and the daily sync.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

const HITECHCLOUD_DEDICATED_CORE_MISSING = 'HiTechCloud core addon is not installed: install hitechcloud-whmcs-core into modules/addons/hitechcloud first.';

function hitechcloud_dedicated_core(): ?\HiTechCloud\Reseller\Whmcs\ServerModule
{
    static $module = null;
    if ($module === null) {
        $bootstrap = (defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 3)) . '/modules/addons/hitechcloud/bootstrap.php';
        if (!is_file($bootstrap)) {
            return null;
        }
        require_once $bootstrap;
        require_once __DIR__ . '/lib/DedicatedGroup.php';
        $module = hitechcloud_reseller_server_module(new \HiTechCloud\Reseller\Group\DedicatedGroup());
    }

    return $module;
}

/** @return array<string, mixed> */
function hitechcloud_dedicated_MetaData(): array
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->metaData() : ['DisplayName' => 'HiTechCloud Dedicated / bare-metal servers and colocation (core missing)', 'APIVersion' => '1.1', 'RequiresServer' => false];
}

/** @return array<string, array<string, mixed>> */
function hitechcloud_dedicated_ConfigOptions(): array
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->configOptions() : ['Core' => ['Type' => 'text', 'Description' => HITECHCLOUD_DEDICATED_CORE_MISSING]];
}

/**
 * @param array<string, mixed> $params
 * @return array<int|string, string>
 */
function hitechcloud_dedicated_ProductLoader(array $params): array
{
    $m = hitechcloud_dedicated_core();
    if ($m === null) {
        throw new \RuntimeException(HITECHCLOUD_DEDICATED_CORE_MISSING);
    }

    return $m->productLoader($params);
}

/**
 * @param array<string, mixed> $params
 * @return array{success: bool, error?: string}
 */
function hitechcloud_dedicated_TestConnection(array $params): array
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->testConnection($params) : ['success' => false, 'error' => HITECHCLOUD_DEDICATED_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_CreateAccount(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->create($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_SuspendAccount(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->suspend($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_UnsuspendAccount(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->unsuspend($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_TerminateAccount(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->terminate($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_ChangePackage(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->changePackage($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_Renew(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->renew($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, string>
 */
function hitechcloud_dedicated_AdminServicesTabFields(array $params): array
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->adminServicesTabFields($params) : ['HiTechCloud' => HITECHCLOUD_DEDICATED_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_AdminServicesTabFieldsSave(array $params): void
{
    $m = hitechcloud_dedicated_core();
    if ($m !== null) {
        $m->adminServicesTabFieldsSave($params);
    }
}

/** @return array<string, string> */
function hitechcloud_dedicated_AdminCustomButtonArray(): array
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->adminButtons() : [];
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_syncnow(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->syncNow($params) : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_dedicated_ClientArea(array $params): array
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->clientArea($params) : ['templatefile' => 'templates/clientarea', 'vars' => ['hc_error' => HITECHCLOUD_DEDICATED_CORE_MISSING, 'hc_actions' => [], 'hc_sections' => [], 'hc_result' => null]];
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_poweron(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'poweron')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_poweroff(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'poweroff')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_reboot(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'reboot')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_reset(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'reset')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_reinstall(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'reinstall')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_rescue(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'rescue')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_rescue_cancel(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'rescue_cancel')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_pdu_on(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'pdu_on')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_dedicated_action_pdu_off(array $params): string
{
    $m = hitechcloud_dedicated_core();

    return $m !== null ? $m->runAction($params, 'pdu_off')->whmcs() : HITECHCLOUD_DEDICATED_CORE_MISSING;
}

