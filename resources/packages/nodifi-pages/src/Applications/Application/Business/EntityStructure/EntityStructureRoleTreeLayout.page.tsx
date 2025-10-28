import Add from '@mui/icons-material/Add';
import { Button, Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { PageLoader, useEntityStructureLayoutRoute, useRoleTree } from '@nodifi/ui';
import { useState } from 'react';
import { Link, Outlet, useParams } from 'react-router-dom';

const EntityStructureRoleTreeLayout = () => {
  const { application } = useParams();
  const { data, isLoading } = useRoleTree(application, { useErrorBoundary: true });
  const { isRoute } = useEntityStructureLayoutRoute();
  const [currentTab, setCurrentTab] = useState<string | false>(false);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack height={'100%'}>
      {!isRoute && (
        <Stack direction={'row'} justifyContent={'space-between'} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs value={currentTab} variant={'scrollable'} scrollButtons={'auto'}>
            {data?.structures?.map((structure, index) => (
              <Tab
                id={`${structure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={paths.applications.application.business.entityStructure.roleTree.structure.href(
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
              to={paths.applications.application.business.entityStructure.create.href(application)}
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
    </Stack>
  );
};

export default EntityStructureRoleTreeLayout;
