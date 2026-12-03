<?php
declare(strict_types=1);

namespace TradeCentric\PunchoutB2b\Model\Config\Source;

use Magento\Company\Model\ResourceModel\Company\CollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Lists the store's B2B companies for the Allowed Companies setting.
 */
class Company implements OptionSourceInterface
{
    /**
     * @var CollectionFactory
     */
    private $companyCollectionFactory;

    /**
     * @param CollectionFactory $companyCollectionFactory
     */
    public function __construct(CollectionFactory $companyCollectionFactory)
    {
        $this->companyCollectionFactory = $companyCollectionFactory;
    }

    /**
     * @return array<int, array{value: int, label: string}>
     */
    public function toOptionArray(): array
    {
        $collection = $this->companyCollectionFactory->create()
            ->addFieldToSelect(['entity_id', 'company_name'])
            ->setOrder('company_name', 'ASC');

        $options = [];
        foreach ($collection as $company) {
            $options[] = [
                'value' => (int) $company->getId(),
                'label' => sprintf('%s (ID %d)', $company->getCompanyName(), $company->getId()),
            ];
        }

        return $options;
    }
}
