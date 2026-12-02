<?php
declare(strict_types=1);

namespace Mconnect\PayflowGuard\Plugin;

use Magento\Framework\Controller\Result\RawFactory;
use Magento\Paypal\Controller\Transparent\Response;
use Mconnect\PayflowGuard\Model\Guard;

/**
 * Answers 404 on /paypal/transparent/response when Payflow Pro is not enabled for the store.
 */
class TransparentResponseGuard
{
    /** @var Guard */
    private $guard;

    /** @var RawFactory */
    private $rawFactory;

    public function __construct(Guard $guard, RawFactory $rawFactory)
    {
        $this->guard = $guard;
        $this->rawFactory = $rawFactory;
    }

    public function aroundExecute(Response $subject, callable $proceed)
    {
        if (!$this->guard->isPayflowProActive()) {
            $this->guard->logBlocked('paypal/transparent/response');
            return $this->rawFactory->create()->setHttpResponseCode(404)->setContents('');
        }
        return $proceed();
    }
}
