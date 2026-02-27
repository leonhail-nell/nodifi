import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  Autograb as AutograbComponent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { AUTOGRAB_LOGO } from '@nodifi/ui/src/constants/autograb';
import { ReactElement } from 'react';

const Autograb = (): ReactElement => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size="md" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="Autograb"
          endAdornment={<img src={AUTOGRAB_LOGO} alt="Autograb" height={28} />}
        />
      </PageHeader>

      <PageContent>
        <AutograbComponent />
      </PageContent>
    </PageContainer>
  );
};

export default Autograb;
