import { PageActions, PageLoader } from '@/components';
import { useRoleTree } from '@/hooks';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Button, Container, Stack, Tab, Tabs, Typography } from '@mui/material';
import { useState } from 'react';
import { Link, Outlet, useMatch, useNavigate, useParams } from 'react-router-dom';

export const RoleTreeLayout = () => {
  const { application } = useParams();
  const { data, isFetching } = useRoleTree(application);
  const [currentTab, setCurrentTab] = useState<string | false>(false);
  const navigate = useNavigate();

  const isNodeDetailsRoute = useMatch('/v2/applications/:application/discovery/role-tree/:structure/:node/details');

  const isCreateBusinessRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:structure/:node/business/create'
  );

  const isCreatePersonRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:structure/:node/person/create'
  );

  const isFinancialAnalysisRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:structure/:node/financial-analysis/*'
  );

  const isFinancialDataRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:structure/:node/financial-data'
  );

  const isConsolidatedGroupRoute = useMatch('/v2/applications/:application/discovery/role-tree/consolidated-group/*');

  const isRoute =
    isNodeDetailsRoute ||
    isCreateBusinessRoute ||
    isCreatePersonRoute ||
    isFinancialAnalysisRoute ||
    isFinancialDataRoute ||
    isConsolidatedGroupRoute;

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack height={'100%'}>
      {!isRoute && (
        <Stack direction={'row'} justifyContent={'space-between'} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs value={currentTab} variant={'scrollable'} scrollButtons={'auto'}>
            {data?.hasConsolidatedGroup && (
              <Tab
                label={
                  <Stack alignItems={'self-start'} width={'100%'}>
                    <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                      Consolidated Group
                    </Typography>
                    <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                      Overview
                    </Typography>
                  </Stack>
                }
                disabled={!data?.hasConsolidatedGroup}
                component={Link}
                to={'./consolidated-group'}
                value={'consolidated-group'}
              />
            )}
            {data?.structures?.map((structure, index) => (
              <Tab
                id={`${structure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={`./${structure.id}`}
                sx={{ maxWidth: '250px' }}
                label={
                  <Stack alignItems={'self-start'} width={'100%'}>
                    <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                      {structure.kind.id === NodifiEnumKindsPart.Applicant
                        ? 'Primary Entity'
                        : structure.meta.purpose || 'Entity'}
                    </Typography>
                    <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                      {structure.entity.name}
                    </Typography>
                  </Stack>
                }
                value={structure.id}
              />
            ))}
          </Tabs>

          <Stack justifyContent={'center'} alignItems={'center'} marginRight={2}>
            <Link
              to={`../spv/create`}
              relative="path"
              state={
                {
                  partKind: { name: 'Special Purpose Vehicle', id: NodifiEnumKindsPart.SpecialPurposeVehicle },
                } satisfies { partKind: App.Data.KindData }
              }
            >
              <Button variant={'text'} startIcon={<Add />}>
                Entity
              </Button>
            </Link>
          </Stack>
        </Stack>
      )}

      <Outlet context={[setCurrentTab, data]} />

      {!isRoute && (
        <Container maxWidth={'lg'}>
          <PageActions
            primaryAction={{
              text: 'Next',
              onClick: () => navigate('../../feasibility', { relative: 'path' }),
            }}
            tertiaryAction={{
              text: 'Back',
              onClick: () => navigate('../../enquiry', { relative: 'path' }),
            }}
          />
        </Container>
      )}
    </Stack>
  );
};
