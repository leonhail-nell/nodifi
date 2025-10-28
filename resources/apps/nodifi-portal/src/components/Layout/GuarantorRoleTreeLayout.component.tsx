import Add from '@mui/icons-material/Add';
import { Button, Stack, Tab, Tabs, Typography } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { PageLoader, useEntityStructureLayoutRoute, useGuarantorRoleTree } from '@nodifi/ui';
import { getNodeTitle } from '@nodifi/utils';
import { useState } from 'react';
import { Link, Outlet, useNavigate, useParams } from 'react-router-dom';

export const GuarantorRoleTreeLayout = () => {
  const { application } = useParams();
  const { data, isLoading } = useGuarantorRoleTree(application);
  const { isRoute } = useEntityStructureLayoutRoute();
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

          <Stack justifyContent={'center'} alignItems={'center'} marginRight={2}>
            <Button
              variant={'text'}
              color={'primary'}
              startIcon={<Add />}
              onClick={() => navigate(paths.applications.application.individual.guarantor.create.href(application))}
            >
              Guarantor
            </Button>
          </Stack>
        </Stack>
      )}

      <Outlet context={[setCurrentTab, data]} />
    </Stack>
  );
};
