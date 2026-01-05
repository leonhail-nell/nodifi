import { NavigationBack } from '@/components/common/NavigationBack.component';
import { useCustomerBusinessApplication } from '@/hooks/useCustomerBusinessApplication';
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
  useNavigation,
  useRoleTreeViewModeContext,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { Link, useParams } from 'react-router';

export const BusinessTreeView = () => {
  const { application, structure } = useParams();
  const { setViewMode } = useRoleTreeViewModeContext();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => setViewMode('list'),
    navigateLabel: 'Application',
  });
  const { data: applicationData, isLoading } = useCustomerBusinessApplication(application);

  const currentStructure = useMemo(
    () => applicationData?.roleTree.structures?.find((s) => s.id === structure),
    [applicationData?.roleTree.structures, structure]
  );

  if (!application || !structure || !applicationData?.roleTree.structures) {
    console.error('Missing required parameters to view role tree');
    return null;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Ownership Tree'}
        />
      </PageHeader>

      <PageContent isLoading={isLoading} height={['100dvh', '100vh']}>
        <Stack
          direction={'row'}
          justifyContent={'space-between'}
          sx={{ borderBottom: 1, borderColor: 'divider', marginX: -2 }}
        >
          <Tabs variant={'scrollable'} scrollButtons={'auto'} value={structure}>
            {applicationData.roleTree.structures.map((rootStructure, index) => (
              <Tab
                id={`${rootStructure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={paths.applications.application.business.entities.structure.href(application, rootStructure.id)}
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
              to={paths.applications.application.business.entities.create.href(application)}
              disabled={applicationData?.factFindLocked}
            >
              Entity
            </Button>
          </Stack>
        </Stack>

        {currentStructure && (
          <RoleTreeFlow data={currentStructure} isCustomerAccessDisabled={applicationData?.factFindLocked} />
        )}
      </PageContent>
    </PageContainer>
  );
};
