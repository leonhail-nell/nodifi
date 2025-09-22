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

const AbnLookup = (): ReactElement => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
        <PageTitle title="ABN Lookup" />
      </PageHeader>

      <PageContent>
        <AbnLookupComponent />
      </PageContent>
    </PageContainer>
  );
};

export default AbnLookup;
