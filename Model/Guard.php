<?php
declare(strict_types=1);

namespace Mconnect\PayflowGuard\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;

class Guard
{
    private const XML_PATH_PAYFLOWPRO_ACTIVE = 'payment/payflowpro/active';

    /** @var ScopeConfigInterface */
    private $scopeConfig;

    /** @var RemoteAddress */
    private $remoteAddress;

    /** @var LoggerInterface */
    private $logger;

    public function __construct(
        ScopeConfigInterface $scopeConfig,
        RemoteAddress $remoteAddress,
        LoggerInterface $logger
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->remoteAddress = $remoteAddress;
        $this->logger = $logger;
    }

    public function isPayflowProActive(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_PAYFLOWPRO_ACTIVE, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function logBlocked(string $entryPoint): void
    {
        $this->logger->info('Blocked Payflow Pro response', [
            'entry_point' => $entryPoint,
            'ip' => (string)$this->remoteAddress->getRemoteAddress(),
        ]);
    }
}
