import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
  YTDPayCalculatorContent,
} from '@nodifi/ui';
import { ReactElement } from 'react';

const YTDPayCalculator = (): ReactElement => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size="md">
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="Year to Date Pay Calculator"
        />
      </PageHeader>

      <PageContent>
        <YTDPayCalculatorContent />
      </PageContent>
    </PageContainer>
  );
};

export default YTDPayCalculator;
