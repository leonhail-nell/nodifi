import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddStructureMenu,
  PageLoader,
  useEntityStructureLayoutRoute,
  useRoleTree,
  useValidatedParams,
} from '@nodifi/ui';
import { useState } from 'react';
import { Link, Outlet } from 'react-router';

const EntityStructureRoleTreeLayout = () => {
  const { application } = useValidatedParams('application');
  const { data, isLoading } = useRoleTree(application, { throwOnError: true });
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

          <AddStructureMenu
            label={'Entity'}
            application={application}
            partKindId={NodifiEnumKindsPart.SpecialPurposeVehicle}
          />
        </Stack>
      )}

      <Outlet context={[setCurrentTab, data]} />
    </Stack>
  );
};

export default EntityStructureRoleTreeLayout;
