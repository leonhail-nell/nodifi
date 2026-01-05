import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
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
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="Glass's Guide"
        />
      </PageHeader>

      <PageContent>
        <GlassGuideComponent />
      </PageContent>
    </PageContainer>
  );
};

export default GlassGuide;
