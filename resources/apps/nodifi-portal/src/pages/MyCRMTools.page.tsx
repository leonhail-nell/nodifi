import { Stack, Typography } from '@mui/material';
import { CRMTools, LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useMemo } from 'react';
import { Link } from 'react-router';

const MyCRMTools = () => {
  const assetTools = useMemo(() => CRMTools.filter((tool) => tool.category === 'asset'), []);
  const commercialTools = useMemo(() => CRMTools.filter((tool) => tool.category === 'commercial'), []);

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
