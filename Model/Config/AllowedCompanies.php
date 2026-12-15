<?php
declare(strict_types=1);

namespace TradeCentric\PunchoutB2b\Model\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Reads the companies a PunchOut setup request may assign to a new customer on a website.
 */
class AllowedCompanies
{
    public const XML_PATH_ALLOWED_COMPANIES = 'punchout2go_punchout_b2b/company/allowed_companies';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @param int $websiteId
     * @return int[]
     */
    public function getCompanyIds(int $websiteId): array
    {
        $value = (string) $this->scopeConfig->getValue(
            self::XML_PATH_ALLOWED_COMPANIES,
            ScopeInterface::SCOPE_WEBSITES,
            $websiteId
        );
        if ($value === '') {
            return [];
        }

        return array_values(array_filter(array_map('intval', explode(',', $value))));
    }

    /**
     * @param int $companyId
     * @param int $websiteId
     * @return bool
     */
    public function isAllowed(int $companyId, int $websiteId): bool
    {
        return in_array($companyId, $this->getCompanyIds($websiteId), true);
    }
}
