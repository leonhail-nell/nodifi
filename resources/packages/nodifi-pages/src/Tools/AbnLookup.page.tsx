import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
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
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="ABN Lookup"
        />
      </PageHeader>

      <PageContent>
        <AbnLookupComponent />
      </PageContent>
    </PageContainer>
  );
};

export default AbnLookup;
