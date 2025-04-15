import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';
import { AbnLookup as AbnLookupComponent, NavigationBack, PageContainer, PageHeader, PageTitle } from '../components';
import { NodifiIntegrations } from '../constants';
import { useEmbed } from '../hooks';

export const AbnLookupPage = (): ReactElement => {
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title="ABN Lookup" />
      </PageHeader>

      <AbnLookupComponent />
    </PageContainer>
  );
};
