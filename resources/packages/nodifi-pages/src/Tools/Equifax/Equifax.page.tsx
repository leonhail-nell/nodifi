import { Box } from '@mui/material';
import { nodifiPortalPaths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxContent,
  LenderResultsLogo,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  useRouteMatch,
} from '@nodifi/ui';

const Equifax = () => {
  const { routeMatch: equifaxRoute } = useRouteMatch([nodifiPortalPaths.equifax.path]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <>
              {!equifaxRoute && <NavigationBack label="Tools" to={paths.tools.href()} />}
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
