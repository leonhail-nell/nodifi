import { Box } from '@mui/material';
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
        <PageTitle
          startAdornment={
            <>
              <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
              <Box component="img" src={LenderResultsLogo.equifax} alt="Equifax" maxHeight={40} />
            </>
          }
        />
      </PageHeader>
      <EquifaxContent />
    </PageContainer>
  );
};

export default Equifax;
