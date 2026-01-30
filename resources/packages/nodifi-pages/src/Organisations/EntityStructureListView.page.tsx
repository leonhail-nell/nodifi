import LanOutlinedIcon from '@mui/icons-material/LanOutlined';
import TableRowsOutlinedIcon from '@mui/icons-material/TableRowsOutlined';
import { Stack, styled, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsEntityType } from '@nodifi/types';
import {
  EntityStructureList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useEntityStructureRemoveRelationship,
  useGetEntityStructure,
  useNotifications,
  useRoleTreeViewModeContext,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate, useRevalidator } from 'react-router';

const StyledToggleButtonGroup = styled(ToggleButtonGroup)(({ theme }) => ({
  '& .MuiToggleButton-root.Mui-selected': {
    backgroundColor: theme.palette.grey[300],
    color: theme.palette.grey[800],
    '&:hover': {
      backgroundColor: theme.palette.grey[400],
    },
  },
}));

const EntityStructureListView = () => {
  const { viewMode, setViewMode } = useRoleTreeViewModeContext();
  const { organisation } = useValidatedParams('organisation');
  const { data: entityStructureData, isSuccess: isSuccessGetOrganisation } = useGetEntityStructure(organisation);
  const revalidator = useRevalidator();
  const notifications = useNotifications();
  const navigate = useNavigate();
  const removeRelationship = useEntityStructureRemoveRelationship();

  const handleNodeClick = useCallback(
    (node: App.Crm.Data.Responses.TreeData) =>
      node.entityType === CrmEnumsEntityType.Individual
        ? navigate(individualsPaths.individuals.individual.home.href(node.nodeId))
        : navigate(organisationsPaths.organisations.organisation.home.href(node.nodeId)),
    [navigate]
  );

  const handleNodeDelete = useCallback(
    (node: App.Crm.Data.Responses.TreeData) => {
      if (!node.edgeId) return;

      removeRelationship.mutate(
        { organisation, partId: node.edgeId },
        {
          onSuccess: () => {
            revalidator.revalidate();
          },
          onError: () => notifications.addNotification({ title: 'Error removing relationship', severity: 'error' }),
        }
      );
    },
    [organisation, removeRelationship, revalidator, notifications]
  );

  return (
    <PageContainer disableGutters={false} size={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Entity Structure'}
          endAdornment={
            <Stack direction="row" justifyContent="space-between">
              <StyledToggleButtonGroup
                exclusive
                size={'medium'}
                value={viewMode}
                onChange={(_, value) => value && setViewMode(value)}
              >
                <ToggleButton value={'tree'}>
                  <LanOutlinedIcon />
                </ToggleButton>
                <ToggleButton value={'list'}>
                  <TableRowsOutlinedIcon />
                </ToggleButton>
              </StyledToggleButtonGroup>
            </Stack>
          }
        />
      </PageHeader>
      <PageContent spacing={2}>
        {isSuccessGetOrganisation && (
          <EntityStructureList
            data={entityStructureData}
            handleNodeClick={handleNodeClick}
            handleNodeDelete={handleNodeDelete}
          />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default EntityStructureListView;
