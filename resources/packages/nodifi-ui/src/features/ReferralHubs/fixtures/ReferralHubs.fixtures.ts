import CLELogo from '../../../../../../../public/assets/img/cle.svg';
import LMGAssetFinanceLogo from '../../../../../../../public/assets/img/lmg-asset-finance.svg';
import LoanMarketAccelerateLogo from '../../../../../../../public/assets/img/loan-market-accelerate.svg';

export const referralHubsResponse = {
  data: [
    {
      id: 1,
      name: 'LMG Asset Finance',
      logoPath: LMGAssetFinanceLogo,
      loanTypes: ['Business', 'Person'],
      description:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean scelerisque turpis id est tempus tincidunt.Sed ipsum neque, molestie ac libero pellentesque, tempus dapibus magna. Morbi quis lacus porttitor, placerat ante laoreet, rutrum lectus.',
      hasAgreement: true,
      available: true,
    },
    {
      id: 2,
      name: 'Commercial Lending Exellence',
      logoPath: CLELogo,
      loanTypes: ['Business'],
      description:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean scelerisque turpis id est tempus tincidunt.Sed ipsum neque, molestie ac libero pellentesque, tempus dapibus magna. Morbi quis lacus porttitor, placerat ante laoreet, rutrum lectus.',
      hasAgreement: true,
      available: true,
    },
    {
      id: 3,
      name: 'Loan Market Accelerate',
      logoPath: LoanMarketAccelerateLogo,
      loanTypes: ['Business', 'Person'],
      description:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean scelerisque turpis id est tempus tincidunt.Sed ipsum neque, molestie ac libero pellentesque, tempus dapibus magna. Morbi quis lacus porttitor, placerat ante laoreet, rutrum lectus.',
      hasAgreement: false,
      available: false,
    },
  ],
  meta: {
    current_page: 1,
    first_page_url: '',
    from: 1,
    last_page: 1,
    last_page_url: '',
    next_page_url: '',
    path: '',
    per_page: 10,
    prev_page_url: '',
    to: 1,
    total: 1,
  },
  links: [
    {
      url: '',
      label: '',
      active: true,
    },
  ],
};

export const ownerResponse = {
  id: 1,
  name: 'LMG Asset Finance',
  logoPath: LMGAssetFinanceLogo,
  loanTypes: ['Business', 'Person'],
  description:
    'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean scelerisque turpis id est tempus tincidunt.Sed ipsum neque, molestie ac libero pellentesque, tempus dapibus magna. Morbi quis lacus porttitor, placerat ante laoreet, rutrum lectus.',
  hasAgreement: true,
  available: true,
};
