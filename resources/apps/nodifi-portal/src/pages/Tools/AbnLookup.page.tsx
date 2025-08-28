import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  AbnLookup as AbnLookupComponent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

const AbnLookup = (): ReactElement => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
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
