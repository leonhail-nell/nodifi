import {
  DistributionSettingsContent,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const DistributionSettings = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'md'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Back" buttonProps={{ onClick: () => navigate('./') }} />}
          title={'Distribution Settings'}
        />
      </PageHeader>
      <PageContent>
        <DistributionSettingsContent />
      </PageContent>
      <PageActions primaryAction={{ text: 'Save', onClick: () => true }} />
    </PageContainer>
  );
};

export default DistributionSettings;
