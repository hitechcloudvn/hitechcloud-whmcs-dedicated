<?php

declare(strict_types=1);

namespace HiTechCloud\Reseller\Group;

use HiTechCloud\Reseller\Action;
use HiTechCloud\Reseller\ActionResult;
use HiTechCloud\Reseller\ApiClient;
use HiTechCloud\Reseller\ServiceGroup;
use HiTechCloud\Reseller\ServiceMethods;

/**
 * Dedicated Server VN / VX1 / Singapore, Bare Metal GPU, Thuê Máy Chủ Vật Lý, Colocation.
 * Power and reinstall run on the bare-metal routes; colocation exposes PDU ports instead.
 */
final class DedicatedGroup extends ServiceGroup
{
    public function slug(): string
    {
        return 'dedicated';
    }

    public function title(): array
    {
        return self::t('Máy chủ riêng & Colocation', 'Dedicated servers & Colocation');
    }

    public function categoryKeywords(): array
    {
        return ['dedicated', 'bare metal', 'máy chủ', 'colocation', 'server'];
    }

    public function actions(): array
    {
        return [
            new Action('poweron', self::t('Bật nguồn', 'Power on'), [['POST /service/@id/poweron']], self::simple('POST', '/service/@id/poweron', [], 'power on requested')),
            new Action('poweroff', self::t('Tắt nguồn', 'Power off'), [['POST /service/@id/poweroff']], self::simple('POST', '/service/@id/poweroff', [], 'power off requested'), true, true),
            new Action('reboot', self::t('Khởi động lại', 'Reboot'), [['POST /service/@id/reboot']], self::simple('POST', '/service/@id/reboot', [], 'reboot requested'), true, true),
            new Action('reset', self::t('Reset cứng', 'Hard reset'), [['POST /service/@id/reset']], self::simple('POST', '/service/@id/reset', [], 'reset requested'), true, true),
            new Action('reinstall', self::t('Cài lại hệ điều hành', 'Reinstall OS'), [['POST /service/@id/reinstall']],
                static function (ApiClient $api, int $id, array $in): ActionResult {
                    $body = ['profile' => (int) $in['profile']];
                    if (!empty($in['rootpassword'])) {
                        $body['rootpassword'] = (string) $in['rootpassword'];
                    }
                    $api->post('/service/' . $id . '/reinstall', $body);

                    return ActionResult::ok('reinstall started');
                }, true, true, [
                    Action::input('profile', self::t('Mã hồ sơ cài đặt (profile)', 'Install profile ID')),
                    Action::input('rootpassword', self::t('Mật khẩu root mới', 'New root password'), 'password', false),
                ]),
            new Action('rescue', self::t('Khởi động cứu hộ', 'Boot rescue'), [['POST /service/@id/rescue']],
                static function (ApiClient $api, int $id, array $in): ActionResult {
                    $api->post('/service/' . $id . '/rescue', array_filter(['template' => (string) ($in['template'] ?? '')]));

                    return ActionResult::ok('rescue requested');
                }, true, true, [Action::input('template', self::t('Mã template cứu hộ', 'Rescue template ID'), 'text', false)]),
            new Action('rescue_cancel', self::t('Huỷ cứu hộ', 'Cancel rescue'), [['POST /service/@id/rescue/cancel']], self::simple('POST', '/service/@id/rescue/cancel', [], 'rescue cancelled')),
            new Action('pdu_on', self::t('Bật cổng PDU', 'PDU port on'), [['POST /service/@id/pdu/@port']], self::pdu('on'), true, true, [Action::input('port', self::t('Cổng PDU', 'PDU port'))]),
            new Action('pdu_off', self::t('Tắt cổng PDU', 'PDU port off'), [['POST /service/@id/pdu/@port']], self::pdu('off'), true, true, [Action::input('port', self::t('Cổng PDU', 'PDU port'))]),
        ];
    }

    public function overview(ApiClient $api, int $serviceId, ServiceMethods $methods): array
    {
        $data = parent::overview($api, $serviceId, $methods);
        foreach (['status' => '/service/@id/status', 'info' => '/service/@id/info', 'ips' => '/service/@id/ips', 'pdu' => '/service/@id/pdu'] as $key => $route) {
            if ($methods->has('GET', $route)) {
                $data[$key] = $api->get(str_replace('@id', (string) $serviceId, $route));
            }
        }

        return $data;
    }

    public function suspendRemote(ApiClient $api, int $serviceId, ServiceMethods $methods): ?string
    {
        if (!$methods->has('POST', '/service/@id/poweroff')) {
            return null;
        }
        $api->post('/service/' . $serviceId . '/poweroff');

        return 'upstream server powered off';
    }

    public function unsuspendRemote(ApiClient $api, int $serviceId, ServiceMethods $methods): ?string
    {
        if (!$methods->has('POST', '/service/@id/poweron')) {
            return null;
        }
        $api->post('/service/' . $serviceId . '/poweron');

        return 'upstream server powered on';
    }

    private static function pdu(string $state): callable
    {
        return static function (ApiClient $api, int $id, array $in) use ($state): ActionResult {
            $port = (int) $in['port'];
            if ($port <= 0) {
                return ActionResult::fail('invalid PDU port');
            }
            $api->post('/service/' . $id . '/pdu/' . $port, ['status' => $state]);

            return ActionResult::ok('PDU port ' . $port . ' ' . $state);
        };
    }
}
