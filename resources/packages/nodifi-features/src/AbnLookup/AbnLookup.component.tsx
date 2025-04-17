import {
  AbnLookup as AbnLookupComponent,
  NavigationBack,
  NodifiIntegrations,
  PageContainer,
  PageHeader,
  PageTitle,
  useEmbed,
} from '@nodifi/ui';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const AbnLookup = (): ReactElement => {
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
