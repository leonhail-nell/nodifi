import Add from '@mui/icons-material/Add';
import { Button, Container, Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { PageActions, PageLoader, useDiscoveryLayoutRoute, useRoleTree } from '@nodifi/ui';
import { useState } from 'react';
import { Link, Outlet, useNavigate, useParams } from 'react-router-dom';

const RoleTreeLayout = () => {
  const { application } = useParams();
  const { data, isLoading } = useRoleTree(application);
  const { isRoute } = useDiscoveryLayoutRoute();
  const [currentTab, setCurrentTab] = useState<string | false>(false);
  const navigate = useNavigate();

  if (isLoading) {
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
                to={paths.applications.application.commercial.discovery.roleTree.consolidatedGroup.href(application)}
                value={'consolidated-group'}
              />
            )}
            {data?.structures?.map((structure, index) => (
              <Tab
                id={`${structure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={paths.applications.application.commercial.discovery.roleTree.structure.href(
                  application,
                  structure.id
                )}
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
              to={paths.applications.application.commercial.discovery.spvCreate.href(application)}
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
              onClick: () => navigate(paths.applications.application.commercial.feasibility.href(application)),
            }}
            tertiaryAction={{
              text: 'Back',
              onClick: () => navigate(paths.applications.application.commercial.enquiry.href(application)),
            }}
          />
        </Container>
      )}
    </Stack>
  );
};

export default RoleTreeLayout;
