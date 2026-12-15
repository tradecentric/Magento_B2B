<?php
declare(strict_types=1);

namespace TradeCentric\PunchoutB2b\Model\PunchoutSessionCollector\CustomerHandler\DataExtractors;

use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Punchout2Go\Punchout\Api\LoggerInterface;
use Punchout2Go\Punchout\Model\DataExtractorInterface;
use TradeCentric\PunchoutB2b\Model\Config\AllowedCompanies;

/**
 * Class CompanyParams
 * @package Tradecentric\PunchoutB2b\Model\PunchoutSessionCollector\CustomerHandler\DataExtractors
 */
class CompanyParams implements DataExtractorInterface
{
    /**
     * @var CompanyRepositoryInterface
     */
    protected $companyRepository;

    /**
     * @var AllowedCompanies
     */
    private $allowedCompanies;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @param CompanyRepositoryInterface $companyRepository
     * @param AllowedCompanies|null $allowedCompanies
     * @param StoreManagerInterface|null $storeManager
     * @param LoggerInterface|null $logger
     */
    public function __construct(
        CompanyRepositoryInterface $companyRepository,
        ?AllowedCompanies $allowedCompanies = null,
        ?StoreManagerInterface $storeManager = null,
        ?LoggerInterface $logger = null
    ) {
        $objectManager = ObjectManager::getInstance();
        $this->companyRepository = $companyRepository;
        $this->allowedCompanies = $allowedCompanies ?: $objectManager->get(AllowedCompanies::class);
        $this->storeManager = $storeManager ?: $objectManager->get(StoreManagerInterface::class);
        $this->logger = $logger ?: $objectManager->get(LoggerInterface::class);
    }

    /**
     * @param array $params
     * @return array
     */
    public function extract(array $params): array
    {
        $result = [];
        $companyId = (int) ($params['custom']['default_company'] ?? 0);
        if ($companyId <= 0 || !$this->isAllowedForCurrentWebsite($companyId)) {
            return $result;
        }
        try {
            $company = $this->companyRepository->get($companyId);
        } catch (NoSuchEntityException $e) {
            return $result;
        }
        $result['extension_attributes'] = [
            'company_attributes' => [
                'company_id' => $company->getId()
            ]
        ];
        return $result;
    }

    /**
     * @param int $companyId
     * @return bool
     */
    private function isAllowedForCurrentWebsite(int $companyId): bool
    {
        $website = $this->storeManager->getWebsite();
        if ($this->allowedCompanies->isAllowed($companyId, (int) $website->getId())) {
            return true;
        }
        $this->logger->log(
            'PunchOut company assignment ignored: the company is not in Allowed Companies for this website.',
            ['company_id' => $companyId, 'website_code' => $website->getCode()]
        );
        return false;
    }
}
