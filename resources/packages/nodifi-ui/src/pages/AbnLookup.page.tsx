import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  AbnLookup as AbnLookupComponent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../components';
import { useCurrentUser } from '../hooks';

export const AbnLookup = (): ReactElement => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle title="ABN Lookup" />
      </PageHeader>

      <PageContent>
        <AbnLookupComponent />
      </PageContent>
    </PageContainer>
  );
};
export default AbnLookup;
