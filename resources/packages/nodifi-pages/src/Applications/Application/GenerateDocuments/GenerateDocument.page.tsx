import BusinessCenterOutlined from '@mui/icons-material/BusinessCenterOutlined';
import { NavigationBack, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { Link } from 'react-router';

const GenerateDocument = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Documents" to={'../documents'} />}
          title={'Generate Document'}
        />
      </PageHeader>
      <PageContent spacing={2}>
        <Link to={'tax-invoice-request'}>
          <NavigationCard
            icon={BusinessCenterOutlined}
            type="vertical"
            title={'Tax Invoice Request'}
            description={'Quickly generate email content when requesting a dealer’s tax invoice for purchase.'}
            sx={{ height: '100%' }}
          />
        </Link>
        <Link to={'brokerage-origination-fee-invoice'}>
          <NavigationCard
            icon={BusinessCenterOutlined}
            type="vertical"
            title={'Brokerage And Origination Fee Invoice'}
            description={'Generates a tax invoice document which can be used for brokerage or origination fees.'}
            sx={{ height: '100%' }}
          />
        </Link>
      </PageContent>
    </PageContainer>
  );
};

export default GenerateDocument;
