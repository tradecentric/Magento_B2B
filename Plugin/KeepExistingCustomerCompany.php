<?php
declare(strict_types=1);

namespace TradeCentric\PunchoutB2b\Plugin;

use Magento\Company\Api\CompanyManagementInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Punchout2Go\Punchout\Model\PunchoutSessionCollector\CustomerHandler\CustomerService;

/**
 * A PunchOut start never moves an existing customer to another company. A customer with no company yet may still be
 * given the requested one, which CompanyParams has already checked against Allowed Companies.
 */
class KeepExistingCustomerCompany
{
    /**
     * @var CompanyManagementInterface
     */
    private $companyManagement;

    /**
     * @param CompanyManagementInterface $companyManagement
     */
    public function __construct(CompanyManagementInterface $companyManagement)
    {
        $this->companyManagement = $companyManagement;
    }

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
        if (!$this->hasCompany($customer)) {
            return [$customer, $params];
        }

        unset($params['extension_attributes']['company_attributes']);
        if (isset($params['extension_attributes']) && $params['extension_attributes'] === []) {
            unset($params['extension_attributes']);
        }

        return [$customer, $params];
    }

    /**
     * Reads the company from the database rather than the customer object, whose company attributes may not be
     * loaded. Any doubt counts as having a company, so the requested one is never applied.
     *
     * @param CustomerInterface $customer
     * @return bool
     */
    private function hasCompany(CustomerInterface $customer): bool
    {
        if (!$customer->getId()) {
            return true;
        }
        try {
            return $this->companyManagement->getByCustomerId((int) $customer->getId()) !== null;
        } catch (\Exception $e) {
            return true;
        }
    }
}
