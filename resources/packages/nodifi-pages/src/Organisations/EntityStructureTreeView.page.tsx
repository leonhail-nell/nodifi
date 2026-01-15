import LanOutlinedIcon from '@mui/icons-material/LanOutlined';
import TableRowsOutlinedIcon from '@mui/icons-material/TableRowsOutlined';
import { Stack, styled, ToggleButton, ToggleButtonGroup } from '@mui/material';
import {
  EntityStructure as EntityStructureTree,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetEntityStructure,
  useRoleTreeViewModeContext,
  useValidatedParams,
} from '@nodifi/ui';
import { ReactFlowProvider } from 'reactflow';

const StyledToggleButtonGroup = styled(ToggleButtonGroup)(({ theme }) => ({
  '& .MuiToggleButton-root.Mui-selected': {
    backgroundColor: theme.palette.grey[300],
    color: theme.palette.grey[800],
    '&:hover': {
      backgroundColor: theme.palette.grey[400],
    },
  },
}));

const EntityStructureTreeView = () => {
  const { setViewMode, viewMode } = useRoleTreeViewModeContext();
  const { organisation } = useValidatedParams('organisation');
  const { data: entityStructureData, isSuccess: isSuccessGetOrganisation } = useGetEntityStructure(organisation);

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
          <ReactFlowProvider>
            <EntityStructureTree data={entityStructureData} />
          </ReactFlowProvider>
        )}
      </PageContent>
    </PageContainer>
  );
};

export default EntityStructureTreeView;
