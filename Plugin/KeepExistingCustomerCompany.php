<?php
declare(strict_types=1);

namespace TradeCentric\PunchoutB2b\Plugin;

use Magento\Customer\Api\Data\CustomerInterface;
use Punchout2Go\Punchout\Model\PunchoutSessionCollector\CustomerHandler\CustomerService;

/**
 * A PunchOut start never changes an existing customer's company; companies are only applied to new accounts.
 */
class KeepExistingCustomerCompany
{
    /**
     * @param CustomerService $subject
     * @param CustomerInterface $customer
     * @param array $params
     * @return array
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeUpdateCustomer(CustomerService $subject, CustomerInterface $customer, array $params = []): array
    {
        unset($params['extension_attributes']['company_attributes']);
        if (isset($params['extension_attributes']) && $params['extension_attributes'] === []) {
            unset($params['extension_attributes']);
        }

        return [$customer, $params];
    }
}
