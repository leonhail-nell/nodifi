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
import { ReactElement } from 'react';

const AUTOGRAB_LOGO_URL = 'https://autograb.com.au/wp-content/uploads/2023/11/ourbrands_autograb.svg';

const Autograb = (): ReactElement => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size="md" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="Autograb"
          endAdornment={<img src={AUTOGRAB_LOGO_URL} alt="Autograb" height={28} />}
        />
      </PageHeader>

      <PageContent>
        <AutograbComponent />
      </PageContent>
    </PageContainer>
  );
};

export default Autograb;
