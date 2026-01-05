import { NavigationBack } from '@/components/common/NavigationBack.component';
import Add from '@mui/icons-material/Add';
import { Button, Stack, Tab, Tabs, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeFlow,
  useGuarantorRoleTree,
  useNavigation,
  useRoleTreeViewModeContext,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { Link } from 'react-router-dom';

export const GuarantorTreeView = () => {
  const { application, structure } = useValidatedParams(['application', 'structure']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => setViewMode('list'),
    navigateLabel: 'Guarantors',
  });
  const { setViewMode } = useRoleTreeViewModeContext();

  const { data: guarantorRoleTree, isLoading } = useGuarantorRoleTree(application);

  const currentStructure = useMemo(
    () => guarantorRoleTree?.structures?.find((s) => s.id === structure),
    [guarantorRoleTree?.structures, structure]
  );

  if (!guarantorRoleTree?.structures) {
    console.error('Missing required parameters to view role tree');
    return null;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Guarantors'}
        />
      </PageHeader>

      <PageContent isLoading={isLoading} height={['100dvh', '100vh']}>
        <Stack
          direction={'row'}
          justifyContent={'space-between'}
          sx={{ borderBottom: 1, borderColor: 'divider', marginX: -2 }}
        >
          <Tabs variant={'scrollable'} scrollButtons={'auto'} value={structure}>
            {guarantorRoleTree.structures.map((rootStructure, index) => (
              <Tab
                id={`${rootStructure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={paths.applications.application.individual.guarantor.roleTree.structure.href(
                  application,
                  rootStructure.id
                )}
                preventScrollReset
                replace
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
            <Button
              variant={'text'}
              startIcon={<Add />}
              component={Link}
              to={paths.applications.application.individual.guarantor.create.href(application)}
            >
              Entity
            </Button>
          </Stack>
        </Stack>

        {currentStructure && <RoleTreeFlow data={currentStructure} allowDeleteNode />}
      </PageContent>
    </PageContainer>
  );
};
