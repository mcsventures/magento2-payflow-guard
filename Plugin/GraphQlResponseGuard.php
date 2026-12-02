<?php
declare(strict_types=1);

namespace Mconnect\PayflowGuard\Plugin;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\PaypalGraphQl\Model\Resolver\PayflowProResponse;
use Mconnect\PayflowGuard\Model\Guard;

/**
 * Refuses the handlePayflowProResponse mutation when Payflow Pro is not enabled for the store,
 * so a forged "declined" payload cannot reach the payment-failed email.
 */
class GraphQlResponseGuard
{
    /** @var Guard */
    private $guard;

    public function __construct(Guard $guard)
    {
        $this->guard = $guard;
    }

    public function beforeResolve(
        PayflowProResponse $subject,
        Field $field,
        $context,
        ResolveInfo $info,
        ?array $value = null,
        ?array $args = null
    ): array {
        $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();
        if (!$this->guard->isPayflowProActive($storeId)) {
            $this->guard->logBlocked('graphql:handlePayflowProResponse');
            throw new GraphQlInputException(__('This payment method is not available.'));
        }
        return [$field, $context, $info, $value, $args];
    }
}
