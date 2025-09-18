import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import { Button, Stack, Tab, Tabs, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeFlow,
  useRoleTree,
  useRoleTreeViewModeContext,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { Link, useParams } from 'react-router-dom';

export const BusinessTreeView = () => {
  const { application, structure } = useParams();
  const { data, isLoading } = useRoleTree(application, { useErrorBoundary: true });
  const { setViewMode } = useRoleTreeViewModeContext();

  const currentStructure = useMemo(
    () => data?.structures?.find((s) => s.id === structure),
    [data?.structures, structure]
  );

  if (!application || !structure) {
    console.error('Missing required parameters to view role tree');
    return null;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Application'} buttonProps={{ onClick: () => setViewMode('list') }} />
        <PageTitle title={'Ownership Tree'} />
      </PageHeader>

      <PageContent isLoading={isLoading} height={'100vh'}>
        <Stack direction={'row'} justifyContent={'space-between'} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs variant={'scrollable'} scrollButtons={'auto'} value={structure}>
            {data?.structures?.map((rootStructure, index) => (
              <Tab
                id={`${rootStructure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={paths.applications.application.business.entities.structure.href(application, rootStructure.id)}
                sx={{ maxWidth: '250px' }}
                label={
                  <Stack alignItems={'self-start'} width={'100%'}>
                    <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                      {rootStructure.kind.id === NodifiEnumKindsPart.Applicant
                        ? 'Primary Entity'
                        : rootStructure.meta.purpose || 'Entity'}
                    </Typography>
                    <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                      {rootStructure.entity.name}
                    </Typography>
                  </Stack>
                }
                value={rootStructure.id}
              />
            ))}
          </Tabs>

          <Stack justifyContent={'center'} alignItems={'center'} marginRight={2}>
            <Link
              to={paths.applications.application.business.entities.structure.href(application, structure)}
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

        {currentStructure && <RoleTreeFlow data={currentStructure} />}
      </PageContent>
    </PageContainer>
  );
};
