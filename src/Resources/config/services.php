<?php declare(strict_types=1);

use Act\BrevoChatWidget\Subscriber\CookieGroupCollectSubscriber;
use Act\BrevoChatWidget\Subscriber\StorefrontRenderSubscriber;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(StorefrontRenderSubscriber::class)
        ->args([service(SystemConfigService::class)])
        ->tag('kernel.event_subscriber');

    $services->set(CookieGroupCollectSubscriber::class)
        ->args([service(SystemConfigService::class)])
        ->tag('kernel.event_subscriber');
};
