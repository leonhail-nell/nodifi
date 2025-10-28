import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxContent,
  LenderResultsLogo,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';

const Equifax = () => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
        <PageTitle
          logo={{
            src: LenderResultsLogo.equifax,
            alt: 'Equifax',
          }}
        />
      </PageHeader>
      <EquifaxContent />
    </PageContainer>
  );
};

export default Equifax;
