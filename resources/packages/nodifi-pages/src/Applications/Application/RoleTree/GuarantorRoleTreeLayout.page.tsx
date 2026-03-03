import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddStructureMenu,
  PageLoader,
  useEntityStructureLayoutRoute,
  useGuarantorRoleTree,
  useValidatedParams,
} from '@nodifi/ui';
import { getNodeTitle } from '@nodifi/utils';
import { useState } from 'react';
import { Link, Outlet } from 'react-router';

const GuarantorRoleTreeLayout = () => {
  const { application } = useValidatedParams('application');
  const { data, isLoading } = useGuarantorRoleTree(application);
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
                to={paths.applications.application.individual.guarantor.roleTree.structure.href(
                  application,
                  structure.id
                )}
                sx={{ maxWidth: '250px' }}
                label={
                  <Stack alignItems={'self-start'} width={'100%'}>
                    <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                      {structure.entity.name}
                    </Typography>
                    <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                      {getNodeTitle(structure)}
                    </Typography>
                  </Stack>
                }
                value={structure.id}
              />
            ))}
          </Tabs>

          <AddStructureMenu label={'Guarantor'} application={application} partKindId={NodifiEnumKindsPart.Guarantor} />
        </Stack>
      )}

      <Outlet context={[setCurrentTab, data]} />
    </Stack>
  );
};

export default GuarantorRoleTreeLayout;
