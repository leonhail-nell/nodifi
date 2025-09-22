import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  GlassGuide as GlassGuideComponent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { ReactElement } from 'react';

const GlassGuide = (): ReactElement => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size="md" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
        <PageTitle title="Glass's Guide" />
      </PageHeader>

      <PageContent>
        <GlassGuideComponent />
      </PageContent>
    </PageContainer>
  );
};

export default GlassGuide;
