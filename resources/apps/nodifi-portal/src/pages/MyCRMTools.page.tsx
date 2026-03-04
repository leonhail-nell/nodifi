import { Stack, Typography } from '@mui/material';
import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  CRMTools,
  LayoutGrid,
  NavigationCard,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { Link } from 'react-router';

const MyCRMTools = () => {
  const { isNewCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  const filteredTools = useMemo(
    () => (isNewCRM ? CRMTools.filter((tool) => tool.id !== 'equifaxReports') : CRMTools),
    [isNewCRM]
  );

  const assetTools = useMemo(() => filteredTools.filter((tool) => tool.category === 'asset'), [filteredTools]);

  const commercialTools = useMemo(
    () => filteredTools.filter((tool) => tool.category === 'commercial'),
    [filteredTools]
  );

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Tools" />
      </PageHeader>
      <PageContent>
        <Stack spacing={4}>
          <Stack spacing={2}>
            <Typography variant="h5">Asset</Typography>
            <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
              {assetTools.map((option) => (
                <Link to={`/tools${option.link}`} key={option.id} onContextMenu={(e) => e.preventDefault()}>
                  <NavigationCard
                    icon={option.icon}
                    type="vertical"
                    title={option.label}
                    description={option.description}
                    sx={{ height: '100%' }}
                    data-testid={option.id}
                  />
                </Link>
              ))}
            </LayoutGrid>
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h5">Commercial</Typography>
            <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
              {commercialTools.map((option) => (
                <Link to={`/tools${option.link}`} key={option.id} onContextMenu={(e) => e.preventDefault()}>
                  <NavigationCard
                    icon={option.icon}
                    type="vertical"
                    title={option.label}
                    description={option.description}
                    sx={{ height: '100%' }}
                    data-testid={option.id}
                  />
                </Link>
              ))}
            </LayoutGrid>
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default MyCRMTools;
